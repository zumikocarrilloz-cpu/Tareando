<?php

namespace Tests\Feature;

use App\Models\Proyecto;
use App\Models\Tarea;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PruebaGestorProyectosTest extends TestCase
{
    use RefreshDatabase;

    private function crearUsuario(array $datos = []): Usuario
    {
        return Usuario::factory()->create($datos);
    }

    public function test_invitados_son_redirigidos_a_ingresar(): void
    {
        $this->get('/')->assertRedirect(route('ingreso'));
    }

    public function test_usuario_puede_registrarse_e_iniciar_sesion(): void
    {
        $respuesta = $this->post('/registro', [
            'nombre' => 'María',
            'apellido' => 'García',
            'nombre_usuario' => 'maria_g',
            'correo' => 'maria@example.com',
            'telefono' => '5512345678',
            'contrasena' => 'secreto123',
            'contrasena_confirmation' => 'secreto123',
        ]);

        $respuesta->assertRedirect(route('panel'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('usuarios', [
            'nombre_usuario' => 'maria_g',
            'correo' => 'maria@example.com',
        ]);

        $this->post('/salir')->assertRedirect(route('ingreso'));
        $this->assertGuest();

        $this->post('/ingresar', [
            'usuario_o_correo' => 'maria_g',
            'contrasena' => 'secreto123',
        ])->assertRedirect(route('panel'));
        $this->assertAuthenticated();
    }

    public function test_formularios_rechazan_cadenas_vacias_y_datos_invalidos(): void
    {
        $usuario = $this->crearUsuario();
        $this->actingAs($usuario);

        $this->post('/usuarios', [
            'nombre' => '1234',
            'apellido' => '   ',
            'nombre_usuario' => 'usuario invalido!',
            'correo' => 'no-es-correo',
            'telefono' => 'abc',
            'contrasena' => '123',
            'contrasena_confirmation' => '456',
        ])->assertSessionHasErrors([
            'nombre',
            'apellido',
            'nombre_usuario',
            'correo',
            'telefono',
            'contrasena',
        ]);

        $this->post('/proyectos', [
            'nombre' => '   ',
            'descripcion' => '',
            'estado' => 'invalido',
        ])->assertSessionHasErrors(['nombre', 'descripcion', 'estado']);

        // Teléfono rechaza símbolos/guiones y más de 10 dígitos
        $this->post('/usuarios', [
            'nombre' => 'Elena',
            'apellido' => 'Torres',
            'nombre_usuario' => 'elena_val',
            'correo' => 'elena_val@example.com',
            'telefono' => '55-1234-5678',
            'contrasena' => 'secreto123',
            'contrasena_confirmation' => 'secreto123',
        ])->assertSessionHasErrors('telefono');

        $this->post('/usuarios', [
            'nombre' => 'Elena',
            'apellido' => 'Torres',
            'nombre_usuario' => 'elena_val2',
            'correo' => 'elena_val2@example.com',
            'telefono' => '55123456789',
            'contrasena' => 'secreto123',
            'contrasena_confirmation' => 'secreto123',
        ])->assertSessionHasErrors('telefono');
    }

    public function test_creador_es_encargado_y_acceso_restringido_a_miembros(): void
    {
        $encargado = $this->crearUsuario();
        $colaborador = $this->crearUsuario();
        $externo = $this->crearUsuario();

        $this->actingAs($encargado);
        $this->post('/proyectos', [
            'nombre' => 'Proyecto Alfa',
            'descripcion' => 'Descripción detallada del proyecto alfa.',
            'estado' => Proyecto::ESTADO_AGENDADO,
        ])->assertRedirect();

        $proyecto = Proyecto::firstOrFail();
        $this->assertEquals($encargado->id, $proyecto->encargado_id);

        $this->post("/proyectos/{$proyecto->id}/colaboradores", [
            'usuario_id' => $colaborador->id,
        ])->assertRedirect();
        $this->assertTrue($proyecto->fresh()->esColaborador($colaborador));

        $this->actingAs($colaborador)->get("/proyectos/{$proyecto->id}")->assertOk();
        $this->actingAs($colaborador)->get("/proyectos/{$proyecto->id}/historial")->assertOk();

        $this->actingAs($externo)->get("/proyectos/{$proyecto->id}")->assertForbidden();
        $this->actingAs($externo)->get("/proyectos/{$proyecto->id}/historial")->assertForbidden();
        $this->actingAs($externo)->post("/proyectos/{$proyecto->id}/comentarios", [
            'tipo' => 'nota',
            'contenido' => 'Intento sin permiso',
        ])->assertForbidden();

        $this->actingAs($colaborador)->post("/proyectos/{$proyecto->id}/colaboradores", [
            'usuario_id' => $externo->id,
        ])->assertForbidden();

        $this->actingAs($encargado)->delete("/proyectos/{$proyecto->id}/colaboradores/{$colaborador->id}")
            ->assertRedirect();
        $this->assertFalse($proyecto->fresh()->esColaborador($colaborador));
    }

    public function test_flujo_tareas_autoasignacion_retroceso_finalizacion_y_regla_proyecto(): void
    {
        $encargado = $this->crearUsuario();
        $colaborador = $this->crearUsuario();

        $proyecto = Proyecto::create([
            'nombre' => 'Proyecto Beta',
            'descripcion' => 'Control estricto de tareas y horas.',
            'estado' => Proyecto::ESTADO_EN_PROCESO,
            'encargado_id' => $encargado->id,
        ]);
        $proyecto->colaboradores()->attach($colaborador->id);

        $this->actingAs($encargado)->post("/proyectos/{$proyecto->id}/tareas", [
            'nombre' => 'Configurar API',
            'descripcion' => 'Endpoints REST iniciales.',
            'estado' => Tarea::ESTADO_AGENDADO,
            'horas_estimadas' => 5.0,
        ])->assertRedirect();

        $tarea = Tarea::firstOrFail();

        $this->actingAs($colaborador)
            ->patch("/proyectos/{$proyecto->id}/tareas/{$tarea->id}/autoasignar")
            ->assertRedirect();
        $this->assertEquals($colaborador->id, $tarea->fresh()->asignado_a);

        $this->actingAs($colaborador)
            ->patch("/proyectos/{$proyecto->id}/tareas/{$tarea->id}/estado", ['estado' => Tarea::ESTADO_EN_PROCESO])
            ->assertRedirect();
        $this->assertEquals(Tarea::ESTADO_EN_PROCESO, $tarea->fresh()->estado);

        $this->actingAs($colaborador)
            ->patch("/proyectos/{$proyecto->id}/tareas/{$tarea->id}/estado", ['estado' => Tarea::ESTADO_EN_REVISION])
            ->assertRedirect();
        $this->assertEquals(Tarea::ESTADO_EN_REVISION, $tarea->fresh()->estado);

        $this->actingAs($colaborador)
            ->patch("/proyectos/{$proyecto->id}/tareas/{$tarea->id}/estado", ['estado' => Tarea::ESTADO_EN_PROCESO])
            ->assertRedirect();
        $this->assertEquals(Tarea::ESTADO_EN_PROCESO, $tarea->fresh()->estado);

        $this->actingAs($colaborador)
            ->patch("/proyectos/{$proyecto->id}/tareas/{$tarea->id}/estado", [
                'estado' => Tarea::ESTADO_FINALIZADO,
                'horas_reales' => 4.5,
            ])
            ->assertSessionHas('error');
        $this->assertNotEquals(Tarea::ESTADO_FINALIZADO, $tarea->fresh()->estado);

        $this->actingAs($encargado)
            ->put("/proyectos/{$proyecto->id}", [
                'nombre' => $proyecto->nombre,
                'descripcion' => $proyecto->descripcion,
                'estado' => Proyecto::ESTADO_FINALIZADO,
            ])
            ->assertSessionHasErrors('estado');
        $this->assertEquals(Proyecto::ESTADO_EN_PROCESO, $proyecto->fresh()->estado);

        $this->actingAs($encargado)
            ->patch("/proyectos/{$proyecto->id}/tareas/{$tarea->id}/estado", [
                'estado' => Tarea::ESTADO_FINALIZADO,
            ])
            ->assertSessionHasErrors('horas_reales');

        $this->actingAs($encargado)
            ->patch("/proyectos/{$proyecto->id}/tareas/{$tarea->id}/estado", [
                'estado' => Tarea::ESTADO_FINALIZADO,
                'horas_reales' => 6.5,
            ])
            ->assertRedirect();
        $tarea->refresh();
        $this->assertEquals(Tarea::ESTADO_FINALIZADO, $tarea->estado);
        $this->assertEquals(6.5, $tarea->horas_reales);
        $this->assertEquals(1.5, $tarea->diferenciaHoras());

        $this->actingAs($encargado)
            ->put("/proyectos/{$proyecto->id}", [
                'nombre' => $proyecto->nombre,
                'descripcion' => $proyecto->descripcion,
                'estado' => Proyecto::ESTADO_FINALIZADO,
            ])
            ->assertRedirect();
        $this->assertEquals(Proyecto::ESTADO_FINALIZADO, $proyecto->fresh()->estado);
    }

    public function test_comentarios_rapidos_e_historial_se_registran(): void
    {
        $encargado = $this->crearUsuario();
        $colaborador = $this->crearUsuario();

        $proyecto = Proyecto::create([
            'nombre' => 'Proyecto Gamma',
            'descripcion' => 'Pruebas de comentarios e historial.',
            'estado' => Proyecto::ESTADO_AGENDADO,
            'encargado_id' => $encargado->id,
        ]);
        $proyecto->colaboradores()->attach($colaborador->id);

        $this->actingAs($colaborador)->post("/proyectos/{$proyecto->id}/comentarios", [
            'tipo' => 'aviso',
            'contenido' => 'Aviso importante: revisión a las 5pm.',
        ])->assertRedirect();

        $this->assertDatabaseHas('comentarios_proyectos', [
            'proyecto_id' => $proyecto->id,
            'usuario_id' => $colaborador->id,
            'tipo' => 'aviso',
            'contenido' => 'Aviso importante: revisión a las 5pm.',
        ]);

        $this->assertDatabaseHas('historial_proyectos', [
            'proyecto_id' => $proyecto->id,
            'usuario_id' => $colaborador->id,
            'accion' => 'comentario_agregado',
        ]);

        $this->actingAs($colaborador)->post("/proyectos/{$proyecto->id}/comentarios", [
            'tipo' => 'nota',
            'contenido' => '   ',
        ])->assertSessionHasErrors('contenido');
    }

    public function test_crud_usuarios_y_todas_las_vistas_renderizan_bien(): void
    {
        $encargado = $this->crearUsuario();
        $otro = $this->crearUsuario();

        $this->get('/ingresar')->assertOk();
        $this->get('/registro')->assertOk();

        $this->actingAs($encargado);

        $this->get('/usuarios')->assertOk();
        $this->get('/usuarios/crear')->assertOk();

        $this->post('/usuarios', [
            'nombre' => 'Elena',
            'apellido' => 'Torres',
            'nombre_usuario' => 'elena_t',
            'correo' => 'elena@example.com',
            'telefono' => '5599887766',
            'contrasena' => 'secreto123',
            'contrasena_confirmation' => 'secreto123',
        ])->assertRedirect(route('usuarios.indice'));

        $usuarioCreado = Usuario::where('nombre_usuario', 'elena_t')->firstOrFail();

        $this->get("/usuarios/{$usuarioCreado->id}")->assertOk();
        $this->get("/usuarios/{$usuarioCreado->id}/editar")->assertOk();

        $this->put("/usuarios/{$usuarioCreado->id}", [
            'nombre' => 'Elena',
            'apellido' => 'Torres',
            'nombre_usuario' => 'elena_torres',
            'correo' => 'elena@example.com',
            'telefono' => '5599887700',
        ])->assertRedirect(route('usuarios.mostrar', $usuarioCreado));

        $this->assertDatabaseHas('usuarios', [
            'id' => $usuarioCreado->id,
            'nombre_usuario' => 'elena_torres',
            'telefono' => '5599887700',
        ]);

        $this->delete("/usuarios/{$encargado->id}")->assertSessionHas('error');
        $this->assertDatabaseHas('usuarios', ['id' => $encargado->id]);

        $this->delete("/usuarios/{$usuarioCreado->id}")->assertRedirect(route('usuarios.indice'));
        $this->assertDatabaseMissing('usuarios', ['id' => $usuarioCreado->id]);

        $proyecto = Proyecto::create([
            'nombre' => 'Proyecto Vista',
            'descripcion' => 'Validación de vistas Blade en español.',
            'estado' => Proyecto::ESTADO_EN_PROCESO,
            'encargado_id' => $encargado->id,
        ]);
        $proyecto->colaboradores()->attach($otro->id);

        $tarea = $proyecto->tareas()->create([
            'nombre' => 'Tarea Vista',
            'descripcion' => 'Descripción de prueba.',
            'estado' => Tarea::ESTADO_EN_PROCESO,
            'horas_estimadas' => 3.5,
            'asignado_a' => $otro->id,
            'creado_por' => $encargado->id,
        ]);

        $this->get('/')->assertOk();
        $this->get('/proyectos')->assertOk();
        $this->get('/proyectos/crear')->assertOk();
        $this->get("/proyectos/{$proyecto->id}")->assertOk();
        $this->get("/proyectos/{$proyecto->id}/editar")->assertOk();
        $this->get("/proyectos/{$proyecto->id}/historial")->assertOk();
        $this->get("/proyectos/{$proyecto->id}/tareas/crear")->assertOk();
        $this->get("/proyectos/{$proyecto->id}/tareas/{$tarea->id}")->assertOk();
        $this->get("/proyectos/{$proyecto->id}/tareas/{$tarea->id}/editar")->assertOk();
    }
}
