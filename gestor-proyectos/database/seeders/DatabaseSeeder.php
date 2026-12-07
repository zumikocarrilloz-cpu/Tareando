<?php

namespace Database\Seeders;

use App\Models\Proyecto;
use App\Models\Tarea;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $carlos = Usuario::create([
            'nombre' => 'Carlos',
            'apellido' => 'Mendoza',
            'nombre_usuario' => 'carlos_m',
            'correo' => 'carlos@equipo.com',
            'telefono' => '5511223344',
            'contrasena' => 'password123',
        ]);

        $ana = Usuario::create([
            'nombre' => 'Ana',
            'apellido' => 'López',
            'nombre_usuario' => 'ana_lopez',
            'correo' => 'ana@equipo.com',
            'telefono' => '5522334455',
            'contrasena' => 'password123',
        ]);

        $luis = Usuario::create([
            'nombre' => 'Luis',
            'apellido' => 'Hernández',
            'nombre_usuario' => 'luis_dev',
            'correo' => 'luis@equipo.com',
            'telefono' => '5533445566',
            'contrasena' => 'password123',
        ]);

        $sofia = Usuario::create([
            'nombre' => 'Sofía',
            'apellido' => 'Ramírez',
            'nombre_usuario' => 'sofia_ux',
            'correo' => 'sofia@equipo.com',
            'telefono' => '5544556677',
            'contrasena' => 'password123',
        ]);

        // Proyecto 1: Portal E-Commerce
        $ecommerce = Proyecto::create([
            'nombre' => 'Portal E-Commerce',
            'descripcion' => 'Desarrollo de tienda en línea con catálogo, carrito de compras, pasarela de pago y panel administrativo.',
            'estado' => Proyecto::ESTADO_EN_PROCESO,
            'encargado_id' => $carlos->id,
        ]);
        $ecommerce->colaboradores()->attach([$ana->id, $luis->id]);
        $ecommerce->registrarHistorial($carlos, 'proyecto_creado', 'Carlos Mendoza creó el proyecto "Portal E-Commerce" con estado En proceso.');
        $ecommerce->registrarHistorial($carlos, 'colaborador_agregado', 'Carlos Mendoza agregó a Ana López (@ana_lopez) como colaborador.');
        $ecommerce->registrarHistorial($carlos, 'colaborador_agregado', 'Carlos Mendoza agregó a Luis Hernández (@luis_dev) como colaborador.');

        $ecommerce->tareas()->create([
            'nombre' => 'Diseño de base de datos',
            'descripcion' => 'Modelado de tablas de productos, pedidos, usuarios e inventario.',
            'estado' => Tarea::ESTADO_FINALIZADO,
            'horas_estimadas' => 6.0,
            'horas_reales' => 5.5,
            'finalizada_en' => now()->subDays(2),
            'asignado_a' => $carlos->id,
            'creado_por' => $carlos->id,
        ]);
        $ecommerce->registrarHistorial($carlos, 'tarea_finalizada', 'Carlos Mendoza finalizó la tarea "Diseño de base de datos" (Estimado: 6 h | Real: 5.5 h).');

        $ecommerce->tareas()->create([
            'nombre' => 'Módulo de carrito y checkout',
            'descripcion' => 'Implementar lógica de carrito persistente y cálculo de impuestos.',
            'estado' => Tarea::ESTADO_EN_REVISION,
            'horas_estimadas' => 8.0,
            'asignado_a' => $ana->id,
            'creado_por' => $carlos->id,
        ]);
        $ecommerce->registrarHistorial($ana, 'tarea_estado', 'Ana López movió la tarea "Módulo de carrito y checkout" de En proceso a En revisión.');

        $ecommerce->tareas()->create([
            'nombre' => 'Integración de pasarela de pagos',
            'descripcion' => 'Conectar webhooks y pruebas en sandbox para pagos con tarjeta.',
            'estado' => Tarea::ESTADO_EN_PROCESO,
            'horas_estimadas' => 10.0,
            'asignado_a' => $luis->id,
            'creado_por' => $carlos->id,
        ]);

        $ecommerce->tareas()->create([
            'nombre' => 'Pruebas de carga y rendimiento',
            'descripcion' => 'Ejecutar pruebas de estrés previas al lanzamiento.',
            'estado' => Tarea::ESTADO_AGENDADO,
            'horas_estimadas' => 4.0,
            'asignado_a' => null,
            'creado_por' => $carlos->id,
        ]);

        $ecommerce->comentarios()->create([
            'usuario_id' => $carlos->id,
            'tipo' => 'aviso',
            'contenido' => 'Recuerden subir sus avances de checkout antes del viernes para hacer la revisión en equipo.',
        ]);
        $ecommerce->comentarios()->create([
            'usuario_id' => $ana->id,
            'tipo' => 'nota',
            'contenido' => 'Ya dejé lista la vista de resumen del carrito en revisión, falta validar el cupón de descuento.',
        ]);

        // Proyecto 2: App Móvil de Inventario
        $inventario = Proyecto::create([
            'nombre' => 'App Móvil de Inventario',
            'descripcion' => 'Aplicación interna para escaneo de códigos QR y control de almacén en tiempo real.',
            'estado' => Proyecto::ESTADO_AGENDADO,
            'encargado_id' => $ana->id,
        ]);
        $inventario->colaboradores()->attach([$carlos->id, $sofia->id]);
        $inventario->registrarHistorial($ana, 'proyecto_creado', 'Ana López creó el proyecto "App Móvil de Inventario" con estado Agendado.');

        $inventario->tareas()->create([
            'nombre' => 'Prototipos UI/UX en Figma',
            'descripcion' => 'Pantallas de escaneo rápido, alertas de stock bajo y ajustes manuales.',
            'estado' => Tarea::ESTADO_EN_PROCESO,
            'horas_estimadas' => 7.5,
            'asignado_a' => $sofia->id,
            'creado_por' => $ana->id,
        ]);

        $inventario->comentarios()->create([
            'usuario_id' => $sofia->id,
            'tipo' => 'nota',
            'contenido' => 'Comparto hoy los primeros bocetos de la pantalla de escaneo.',
        ]);

        // Proyecto 3: Sistema de Reportes BI
        $bi = Proyecto::create([
            'nombre' => 'Sistema de Reportes BI',
            'descripcion' => 'Tableros ejecutivos mensuales de ventas y métricas operativas.',
            'estado' => Proyecto::ESTADO_FINALIZADO,
            'encargado_id' => $sofia->id,
        ]);
        $bi->colaboradores()->attach([$luis->id]);
        $bi->registrarHistorial($sofia, 'proyecto_creado', 'Sofía Ramírez creó el proyecto "Sistema de Reportes BI".');
        $bi->tareas()->create([
            'nombre' => 'Exportación PDF y Excel',
            'descripcion' => 'Generación automatizada de reportes mensuales.',
            'estado' => Tarea::ESTADO_FINALIZADO,
            'horas_estimadas' => 5.0,
            'horas_reales' => 6.5,
            'finalizada_en' => now()->subDay(),
            'asignado_a' => $luis->id,
            'creado_por' => $sofia->id,
        ]);
        $bi->registrarHistorial($sofia, 'proyecto_estado', 'Sofía Ramírez cambió el estado del proyecto de En proceso a Finalizado.');
    }
}
