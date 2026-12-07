<?php

namespace App\Http\Controllers;

use App\Models\HistorialProyecto;
use App\Models\Proyecto;
use App\Models\Tarea;
use App\Models\Usuario;
use App\Support\ValidacionEspanol;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProyectoControlador extends Controlador
{
    private function verificarMiembro(Proyecto $proyecto): void
    {
        if (!$proyecto->esMiembro(Auth::user())) {
            abort(403, 'Solo el encargado o los colaboradores tienen acceso a este proyecto.');
        }
    }

    private function verificarEncargado(Proyecto $proyecto): void
    {
        if (!$proyecto->esEncargado(Auth::user())) {
            abort(403, 'Solo el encargado del proyecto puede realizar esta acción.');
        }
    }

    public function indice(Request $solicitud): View
    {
        $usuario = Auth::user();
        $estado = (string) $solicitud->query('estado', '');
        $busqueda = trim((string) $solicitud->query('buscar', ''));

        $proyectos = Proyecto::accesiblesPor($usuario)
            ->with(['encargado', 'colaboradores'])
            ->withCount([
                'tareas',
                'tareas as tareas_completadas_count' => fn ($q) => $q->where('estado', Tarea::ESTADO_FINALIZADO),
            ])
            ->withSum('tareas as suma_horas_estimadas', 'horas_estimadas')
            ->withSum('tareas as suma_horas_reales', 'horas_reales')
            ->when(array_key_exists($estado, Proyecto::ESTADOS), fn ($q) => $q->where('estado', $estado))
            ->when($busqueda !== '', function ($consulta) use ($busqueda) {
                $consulta->where(function ($q) use ($busqueda) {
                    $q->where('nombre', 'like', "%{$busqueda}%")
                        ->orWhere('descripcion', 'like', "%{$busqueda}%");
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('proyectos.indice', compact('proyectos', 'estado', 'busqueda'));
    }

    public function crear(): View
    {
        $usuarios = Usuario::where('id', '!=', Auth::id())
            ->orderBy('nombre')
            ->orderBy('apellido')
            ->get();

        return view('proyectos.crear', compact('usuarios'));
    }

    public function guardar(Request $solicitud): RedirectResponse
    {
        $usuario = Auth::user();

        $datosValidados = $solicitud->validate(
            [
                'nombre' => ['required', 'string', 'min:3', 'max:150'],
                'descripcion' => ['required', 'string', 'min:5', 'max:2000'],
                'estado' => ['required', 'in:' . Proyecto::ESTADO_AGENDADO . ',' . Proyecto::ESTADO_EN_PROCESO],
                'colaboradores' => ['nullable', 'array'],
                'colaboradores.*' => ['integer', 'exists:usuarios,id', 'not_in:' . $usuario->id],
            ],
            array_merge(ValidacionEspanol::mensajes(), [
                'estado.in' => 'Un proyecto nuevo solo puede crearse con estado Agendado o En proceso.',
                'colaboradores.*.not_in' => 'Ya eres el encargado del proyecto, no necesitas agregarte como colaborador.',
            ]),
            ValidacionEspanol::atributos()
        );

        $proyecto = Proyecto::create([
            'nombre' => $datosValidados['nombre'],
            'descripcion' => $datosValidados['descripcion'],
            'estado' => $datosValidados['estado'],
            'encargado_id' => $usuario->id,
        ]);

        $proyecto->registrarHistorial(
            $usuario,
            'proyecto_creado',
            "{$usuario->nombre_completo} creó el proyecto \"{$proyecto->nombre}\" con estado {$proyecto->etiquetaEstado()}."
        );

        $idsColaboradores = collect($datosValidados['colaboradores'] ?? [])->unique()->values();
        if ($idsColaboradores->isNotEmpty()) {
            $proyecto->colaboradores()->attach($idsColaboradores->all());
            $agregados = Usuario::whereIn('id', $idsColaboradores)->get();
            foreach ($agregados as $colaborador) {
                $proyecto->registrarHistorial(
                    $usuario,
                    'colaborador_agregado',
                    "{$usuario->nombre_completo} agregó a {$colaborador->nombre_completo} (@{$colaborador->nombre_usuario}) como colaborador."
                );
            }
        }

        return redirect()->route('proyectos.mostrar', $proyecto)
            ->with('exito', 'Proyecto creado exitosamente. Ahora eres el encargado de este proyecto.');
    }

    public function mostrar(Request $solicitud, Proyecto $proyecto): View
    {
        $this->verificarMiembro($proyecto);

        $filtroEstadoTarea = (string) $solicitud->query('estado_tarea', '');

        $proyecto->load([
            'encargado',
            'colaboradores' => fn ($q) => $q->orderBy('nombre')->orderBy('apellido'),
            'comentarios.usuario',
        ]);

        $todasLasTareas = $proyecto->tareas()->with(['asignado', 'creador'])->latest()->get();

        $tareas = $filtroEstadoTarea !== '' && array_key_exists($filtroEstadoTarea, Tarea::ESTADOS)
            ? $todasLasTareas->where('estado', $filtroEstadoTarea)->values()
            : $todasLasTareas;

        $conteoTareas = [
            'total' => $todasLasTareas->count(),
            Tarea::ESTADO_AGENDADO => $todasLasTareas->where('estado', Tarea::ESTADO_AGENDADO)->count(),
            Tarea::ESTADO_EN_PROCESO => $todasLasTareas->where('estado', Tarea::ESTADO_EN_PROCESO)->count(),
            Tarea::ESTADO_EN_REVISION => $todasLasTareas->where('estado', Tarea::ESTADO_EN_REVISION)->count(),
            Tarea::ESTADO_FINALIZADO => $todasLasTareas->where('estado', Tarea::ESTADO_FINALIZADO)->count(),
        ];

        $totalEstimadas = round((float) $todasLasTareas->sum('horas_estimadas'), 2);
        $totalReales = round((float) $todasLasTareas->whereNotNull('horas_reales')->sum('horas_reales'), 2);
        $estimadasFinalizadas = round((float) $todasLasTareas->where('estado', Tarea::ESTADO_FINALIZADO)->sum('horas_estimadas'), 2);

        $idsMiembros = $proyecto->todosLosMiembros()->pluck('id')->all();
        $usuariosDisponibles = Usuario::whereNotIn('id', $idsMiembros)
            ->orderBy('nombre')
            ->orderBy('apellido')
            ->get();

        $historialesRecientes = $proyecto->historiales()->with('usuario')->take(5)->get();

        return view('proyectos.mostrar', compact(
            'proyecto',
            'tareas',
            'filtroEstadoTarea',
            'conteoTareas',
            'totalEstimadas',
            'totalReales',
            'estimadasFinalizadas',
            'usuariosDisponibles',
            'historialesRecientes'
        ));
    }

    public function editar(Proyecto $proyecto): View
    {
        $this->verificarEncargado($proyecto);

        return view('proyectos.editar', compact('proyecto'));
    }

    public function actualizar(Request $solicitud, Proyecto $proyecto): RedirectResponse
    {
        $this->verificarEncargado($proyecto);

        $datosValidados = $solicitud->validate(
            [
                'nombre' => ['required', 'string', 'min:3', 'max:150'],
                'descripcion' => ['required', 'string', 'min:5', 'max:2000'],
                'estado' => ['required', 'in:' . implode(',', array_keys(Proyecto::ESTADOS))],
            ],
            ValidacionEspanol::mensajes(),
            ValidacionEspanol::atributos()
        );

        if ($datosValidados['estado'] === Proyecto::ESTADO_FINALIZADO && !$proyecto->puedeFinalizarse()) {
            $pendientes = $proyecto->cantidadTareasPendientes();

            return back()
                ->withInput()
                ->withErrors([
                    'estado' => "No puedes finalizar el proyecto porque aún tiene {$pendientes} tarea(s) sin finalizar.",
                ])
                ->with('error', "No puedes finalizar el proyecto porque aún tiene {$pendientes} tarea(s) sin finalizar.");
        }

        $estadoAnterior = $proyecto->estado;
        $nombreAnterior = $proyecto->nombre;
        $usuario = Auth::user();

        $proyecto->update($datosValidados);

        if ($estadoAnterior !== $proyecto->estado) {
            $etiquetaAnterior = Proyecto::ESTADOS[$estadoAnterior] ?? $estadoAnterior;
            $proyecto->registrarHistorial(
                $usuario,
                'proyecto_estado',
                "{$usuario->nombre_completo} cambió el estado del proyecto de {$etiquetaAnterior} a {$proyecto->etiquetaEstado()}."
            );
        }

        if ($nombreAnterior !== $proyecto->nombre || $proyecto->wasChanged('descripcion')) {
            $proyecto->registrarHistorial(
                $usuario,
                'proyecto_actualizado',
                "{$usuario->nombre_completo} actualizó la información del proyecto \"{$proyecto->nombre}\"."
            );
        }

        return redirect()->route('proyectos.mostrar', $proyecto)
            ->with('exito', 'Proyecto actualizado correctamente.');
    }

    public function eliminar(Proyecto $proyecto): RedirectResponse
    {
        $this->verificarEncargado($proyecto);

        $nombre = $proyecto->nombre;
        $proyecto->delete();

        return redirect()->route('proyectos.indice')
            ->with('exito', "Proyecto \"{$nombre}\" eliminado correctamente.");
    }

    public function agregarColaborador(Request $solicitud, Proyecto $proyecto): RedirectResponse
    {
        $this->verificarEncargado($proyecto);

        $datosValidados = $solicitud->validate(
            [
                'usuario_id' => ['required', 'integer', 'exists:usuarios,id'],
            ],
            ValidacionEspanol::mensajes(),
            ValidacionEspanol::atributos()
        );

        $colaborador = Usuario::findOrFail($datosValidados['usuario_id']);

        if ((int) $colaborador->id === (int) $proyecto->encargado_id) {
            return back()->with('error', "{$colaborador->nombre_completo} ya es el encargado del proyecto.");
        }

        if ($proyecto->esColaborador($colaborador)) {
            return back()->with('error', "{$colaborador->nombre_completo} ya es colaborador de este proyecto.");
        }

        $proyecto->colaboradores()->attach($colaborador->id);

        $actor = Auth::user();
        $proyecto->registrarHistorial(
            $actor,
            'colaborador_agregado',
            "{$actor->nombre_completo} agregó a {$colaborador->nombre_completo} (@{$colaborador->nombre_usuario}) como colaborador."
        );

        return back()->with('exito', "{$colaborador->nombre_completo} fue agregado como colaborador.");
    }

    public function eliminarColaborador(Proyecto $proyecto, Usuario $colaborador): RedirectResponse
    {
        $this->verificarEncargado($proyecto);

        if (!$proyecto->esColaborador($colaborador)) {
            return back()->with('error', 'El usuario indicado no es colaborador de este proyecto.');
        }

        $proyecto->colaboradores()->detach($colaborador->id);

        $cantidadDesasignadas = $proyecto->tareas()
            ->where('asignado_a', $colaborador->id)
            ->update(['asignado_a' => null]);

        $actor = Auth::user();
        $extra = $cantidadDesasignadas > 0 ? " Se desasignaron {$cantidadDesasignadas} tarea(s)." : '';
        $proyecto->registrarHistorial(
            $actor,
            'colaborador_eliminado',
            "{$actor->nombre_completo} eliminó a {$colaborador->nombre_completo} (@{$colaborador->nombre_usuario}) del proyecto.{$extra}"
        );

        return back()->with('exito', "{$colaborador->nombre_completo} fue eliminado de los colaboradores.");
    }

    public function historial(Request $solicitud, Proyecto $proyecto): View
    {
        $this->verificarMiembro($proyecto);

        $filtroMiembro = $solicitud->query('usuario_id');
        $filtroAccion = (string) $solicitud->query('accion', '');

        $historiales = $proyecto->historiales()
            ->with('usuario')
            ->when($filtroMiembro, fn ($q) => $q->where('usuario_id', $filtroMiembro))
            ->when(array_key_exists($filtroAccion, HistorialProyecto::ACCIONES), fn ($q) => $q->where('accion', $filtroAccion))
            ->paginate(20)
            ->withQueryString();

        $miembros = $proyecto->todosLosMiembros();

        return view('proyectos.historial', compact('proyecto', 'historiales', 'miembros', 'filtroMiembro', 'filtroAccion'));
    }
}
