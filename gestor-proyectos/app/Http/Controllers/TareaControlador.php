<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\Tarea;
use App\Models\Usuario;
use App\Support\ValidacionEspanol;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TareaControlador extends Controlador
{
    private function verificarMiembroProyecto(Proyecto $proyecto): void
    {
        if (!$proyecto->esMiembro(Auth::user())) {
            abort(403, 'Solo los miembros del proyecto pueden acceder a sus tareas.');
        }
    }

    private function verificarTareaDelProyecto(Proyecto $proyecto, Tarea $tarea): void
    {
        if ((int) $tarea->proyecto_id !== (int) $proyecto->id) {
            abort(404);
        }
    }

    private function idsMiembrosPermitidos(Proyecto $proyecto): array
    {
        return $proyecto->todosLosMiembros()->pluck('id')->all();
    }

    public function crear(Proyecto $proyecto): View
    {
        $this->verificarMiembroProyecto($proyecto);

        $miembros = $proyecto->todosLosMiembros();
        $esEncargado = $proyecto->esEncargado(Auth::user());

        return view('tareas.crear', compact('proyecto', 'miembros', 'esEncargado'));
    }

    public function guardar(Request $solicitud, Proyecto $proyecto): RedirectResponse
    {
        $this->verificarMiembroProyecto($proyecto);

        $usuario = Auth::user();
        $esEncargado = $proyecto->esEncargado($usuario);
        $idsMiembros = $this->idsMiembrosPermitidos($proyecto);

        $datosValidados = $solicitud->validate(
            [
                'nombre' => ['required', 'string', 'min:3', 'max:150'],
                'descripcion' => ['required', 'string', 'min:3', 'max:2000'],
                'estado' => [
                    'required',
                    Rule::in([
                        Tarea::ESTADO_AGENDADO,
                        Tarea::ESTADO_EN_PROCESO,
                        Tarea::ESTADO_EN_REVISION,
                    ]),
                ],
                'horas_estimadas' => ['required', 'numeric', 'min:0.1', 'max:9999.99'],
                'asignado_a' => ['nullable', 'integer', Rule::in($idsMiembros)],
            ],
            array_merge(ValidacionEspanol::mensajes(), [
                'estado.in' => 'Al crear una tarea solo puedes elegir Agendado, En proceso o En revisión.',
                'asignado_a.in' => 'Solo puedes asignar tareas a miembros del proyecto.',
            ]),
            ValidacionEspanol::atributos()
        );

        $asignadoA = $datosValidados['asignado_a'] ?? null;

        if (!$esEncargado && $asignadoA !== null && (int) $asignadoA !== (int) $usuario->id) {
            return back()
                ->withInput()
                ->withErrors(['asignado_a' => 'Como colaborador, solo puedes asignarte la tarea a ti mismo o dejarla sin asignar.']);
        }

        $tarea = $proyecto->tareas()->create([
            'nombre' => $datosValidados['nombre'],
            'descripcion' => $datosValidados['descripcion'],
            'estado' => $datosValidados['estado'],
            'horas_estimadas' => $datosValidados['horas_estimadas'],
            'asignado_a' => $asignadoA,
            'creado_por' => $usuario->id,
        ]);

        if ($proyecto->estado === Proyecto::ESTADO_FINALIZADO) {
            $proyecto->update(['estado' => Proyecto::ESTADO_EN_PROCESO]);
            $proyecto->registrarHistorial(
                $usuario,
                'proyecto_estado',
                "{$usuario->nombre_completo} reabrió el proyecto a En proceso al agregar una nueva tarea pendiente."
            );
        }

        $textoAsignado = $tarea->asignado ? " (asignada a {$tarea->asignado->nombre_completo})" : ' (sin asignar)';
        $proyecto->registrarHistorial(
            $usuario,
            'tarea_creada',
            "{$usuario->nombre_completo} creó la tarea \"{$tarea->nombre}\" con {$tarea->horas_estimadas} h estimadas{$textoAsignado}."
        );

        return redirect()->route('proyectos.mostrar', $proyecto)
            ->with('exito', "Tarea \"{$tarea->nombre}\" creada correctamente.");
    }

    public function mostrar(Proyecto $proyecto, Tarea $tarea): View
    {
        $this->verificarMiembroProyecto($proyecto);
        $this->verificarTareaDelProyecto($proyecto, $tarea);

        $tarea->load(['asignado', 'creador']);
        $miembros = $proyecto->todosLosMiembros();

        return view('tareas.mostrar', compact('proyecto', 'tarea', 'miembros'));
    }

    public function editar(Proyecto $proyecto, Tarea $tarea): View
    {
        $this->verificarMiembroProyecto($proyecto);
        $this->verificarTareaDelProyecto($proyecto, $tarea);

        $usuario = Auth::user();
        $esEncargado = $proyecto->esEncargado($usuario);

        if ($tarea->estaFinalizada() && !$esEncargado) {
            abort(403, 'Esta tarea ya está finalizada y solo el encargado del proyecto puede modificarla o reabrirla.');
        }

        $miembros = $proyecto->todosLosMiembros();

        return view('tareas.editar', compact('proyecto', 'tarea', 'miembros', 'esEncargado'));
    }

    public function actualizar(Request $solicitud, Proyecto $proyecto, Tarea $tarea): RedirectResponse
    {
        $this->verificarMiembroProyecto($proyecto);
        $this->verificarTareaDelProyecto($proyecto, $tarea);

        $usuario = Auth::user();
        $esEncargado = $proyecto->esEncargado($usuario);
        $idsMiembros = $this->idsMiembrosPermitidos($proyecto);

        if ($tarea->estaFinalizada() && !$esEncargado) {
            abort(403, 'Solo el encargado del proyecto puede modificar una tarea finalizada.');
        }

        $datosValidados = $solicitud->validate(
            [
                'nombre' => ['required', 'string', 'min:3', 'max:150'],
                'descripcion' => ['required', 'string', 'min:3', 'max:2000'],
                'estado' => ['required', Rule::in(array_keys(Tarea::ESTADOS))],
                'horas_estimadas' => ['required', 'numeric', 'min:0.1', 'max:9999.99'],
                'horas_reales' => [
                    'nullable',
                    Rule::requiredIf(fn () => $solicitud->input('estado') === Tarea::ESTADO_FINALIZADO),
                    'numeric',
                    'min:0.1',
                    'max:9999.99',
                ],
                'asignado_a' => ['nullable', 'integer', Rule::in($idsMiembros)],
            ],
            array_merge(ValidacionEspanol::mensajes(), [
                'asignado_a.in' => 'Solo puedes asignar tareas a miembros del proyecto.',
                'horas_reales.required' => 'Debes ingresar las horas reales invertidas al finalizar la tarea.',
            ]),
            ValidacionEspanol::atributos()
        );

        if ($datosValidados['estado'] === Tarea::ESTADO_FINALIZADO && !$esEncargado) {
            return back()
                ->withInput()
                ->withErrors(['estado' => 'Solamente el encargado del proyecto puede finalizar una tarea.']);
        }

        $nuevoAsignado = $datosValidados['asignado_a'] ?? null;
        if (!$esEncargado && (int) $nuevoAsignado !== (int) $tarea->asignado_a && (int) $nuevoAsignado !== (int) $usuario->id) {
            return back()
                ->withInput()
                ->withErrors(['asignado_a' => 'Como colaborador, solo puedes asignarte la tarea a ti mismo.']);
        }

        $estadoAnterior = $tarea->estado;
        $asignadoAnteriorId = $tarea->asignado_a;

        $datosActualizar = [
            'nombre' => $datosValidados['nombre'],
            'descripcion' => $datosValidados['descripcion'],
            'estado' => $datosValidados['estado'],
            'horas_estimadas' => $datosValidados['horas_estimadas'],
            'asignado_a' => $nuevoAsignado,
        ];

        if ($datosValidados['estado'] === Tarea::ESTADO_FINALIZADO) {
            $datosActualizar['horas_reales'] = $datosValidados['horas_reales'];
            $datosActualizar['finalizada_en'] = $tarea->finalizada_en ?? now();
        } else {
            $datosActualizar['horas_reales'] = null;
            $datosActualizar['finalizada_en'] = null;
        }

        $tarea->update($datosActualizar);

        if ($estadoAnterior === Tarea::ESTADO_FINALIZADO && $tarea->estado !== Tarea::ESTADO_FINALIZADO && $proyecto->estado === Proyecto::ESTADO_FINALIZADO) {
            $proyecto->update(['estado' => Proyecto::ESTADO_EN_PROCESO]);
            $proyecto->registrarHistorial(
                $usuario,
                'proyecto_estado',
                "{$usuario->nombre_completo} cambió el proyecto a En proceso porque se reabrió la tarea \"{$tarea->nombre}\"."
            );
        }

        $this->registrarCambiosTarea($proyecto, $tarea, $usuario, $estadoAnterior, $asignadoAnteriorId);

        return redirect()->route('proyectos.mostrar', $proyecto)
            ->with('exito', "Tarea \"{$tarea->nombre}\" actualizada correctamente.");
    }

    public function cambiarEstado(Request $solicitud, Proyecto $proyecto, Tarea $tarea): RedirectResponse
    {
        $this->verificarMiembroProyecto($proyecto);
        $this->verificarTareaDelProyecto($proyecto, $tarea);

        $usuario = Auth::user();
        $esEncargado = $proyecto->esEncargado($usuario);

        if ($tarea->estaFinalizada() && !$esEncargado) {
            abort(403, 'Solo el encargado del proyecto puede cambiar el estado de una tarea finalizada.');
        }

        $datosValidados = $solicitud->validate(
            [
                'estado' => ['required', Rule::in(array_keys(Tarea::ESTADOS))],
                'horas_reales' => [
                    'nullable',
                    Rule::requiredIf(fn () => $solicitud->input('estado') === Tarea::ESTADO_FINALIZADO),
                    'numeric',
                    'min:0.1',
                    'max:9999.99',
                ],
            ],
            array_merge(ValidacionEspanol::mensajes(), [
                'horas_reales.required' => 'Para finalizar la tarea debes registrar las horas reales invertidas.',
            ]),
            ValidacionEspanol::atributos()
        );

        $nuevoEstado = $datosValidados['estado'];

        if ($nuevoEstado === Tarea::ESTADO_FINALIZADO && !$esEncargado) {
            return back()->with('error', 'Solamente el encargado del proyecto puede finalizar una tarea.');
        }

        $estadoAnterior = $tarea->estado;

        if ($estadoAnterior === $nuevoEstado && $nuevoEstado !== Tarea::ESTADO_FINALIZADO) {
            return back();
        }

        $tarea->update([
            'estado' => $nuevoEstado,
            'horas_reales' => $nuevoEstado === Tarea::ESTADO_FINALIZADO ? $datosValidados['horas_reales'] : null,
            'finalizada_en' => $nuevoEstado === Tarea::ESTADO_FINALIZADO ? now() : null,
        ]);

        if ($estadoAnterior === Tarea::ESTADO_FINALIZADO && $nuevoEstado !== Tarea::ESTADO_FINALIZADO && $proyecto->estado === Proyecto::ESTADO_FINALIZADO) {
            $proyecto->update(['estado' => Proyecto::ESTADO_EN_PROCESO]);
            $proyecto->registrarHistorial(
                $usuario,
                'proyecto_estado',
                "{$usuario->nombre_completo} regresó el proyecto a En proceso al reabrir la tarea \"{$tarea->nombre}\"."
            );
        }

        if ($nuevoEstado === Tarea::ESTADO_FINALIZADO) {
            $proyecto->registrarHistorial(
                $usuario,
                'tarea_finalizada',
                "{$usuario->nombre_completo} finalizó la tarea \"{$tarea->nombre}\" (Estimado: {$tarea->horas_estimadas} h | Real: {$tarea->horas_reales} h).",
                [
                    'tarea_id' => $tarea->id,
                    'horas_estimadas' => $tarea->horas_estimadas,
                    'horas_reales' => $tarea->horas_reales,
                ]
            );
        } elseif ($estadoAnterior !== $nuevoEstado) {
            $etiquetaAnterior = Tarea::ESTADOS[$estadoAnterior] ?? $estadoAnterior;
            $proyecto->registrarHistorial(
                $usuario,
                'tarea_estado',
                "{$usuario->nombre_completo} movió la tarea \"{$tarea->nombre}\" de {$etiquetaAnterior} a {$tarea->etiquetaEstado()}."
            );
        }

        return back()->with('exito', "Estado de \"{$tarea->nombre}\" actualizado a {$tarea->etiquetaEstado()}.");
    }

    public function autoasignar(Proyecto $proyecto, Tarea $tarea): RedirectResponse
    {
        $this->verificarMiembroProyecto($proyecto);
        $this->verificarTareaDelProyecto($proyecto, $tarea);

        $usuario = Auth::user();

        if ($tarea->estaFinalizada()) {
            return back()->with('error', 'No puedes reasignar una tarea que ya fue finalizada.');
        }

        if ((int) $tarea->asignado_a === (int) $usuario->id) {
            return back()->with('exito', 'Esta tarea ya está asignada a ti.');
        }

        $tarea->update(['asignado_a' => $usuario->id]);

        $proyecto->registrarHistorial(
            $usuario,
            'tarea_asignada',
            "{$usuario->nombre_completo} se autoasignó la tarea \"{$tarea->nombre}\"."
        );

        return back()->with('exito', "Te asignaste la tarea \"{$tarea->nombre}\".");
    }

    public function eliminar(Proyecto $proyecto, Tarea $tarea): RedirectResponse
    {
        $this->verificarMiembroProyecto($proyecto);
        $this->verificarTareaDelProyecto($proyecto, $tarea);

        $usuario = Auth::user();
        $esEncargado = $proyecto->esEncargado($usuario);

        if (!$esEncargado && ((int) $tarea->creado_por !== (int) $usuario->id || $tarea->estaFinalizada())) {
            abort(403, 'Solo el encargado del proyecto puede eliminar esta tarea.');
        }

        $nombreTarea = $tarea->nombre;
        $tarea->delete();

        $proyecto->registrarHistorial(
            $usuario,
            'tarea_eliminada',
            "{$usuario->nombre_completo} eliminó la tarea \"{$nombreTarea}\"."
        );

        return redirect()->route('proyectos.mostrar', $proyecto)
            ->with('exito', "Tarea \"{$nombreTarea}\" eliminada.");
    }

    private function registrarCambiosTarea(Proyecto $proyecto, Tarea $tarea, Usuario $usuario, string $estadoAnterior, ?int $asignadoAnteriorId): void
    {
        if ($estadoAnterior !== $tarea->estado) {
            if ($tarea->estado === Tarea::ESTADO_FINALIZADO) {
                $proyecto->registrarHistorial(
                    $usuario,
                    'tarea_finalizada',
                    "{$usuario->nombre_completo} finalizó la tarea \"{$tarea->nombre}\" (Estimado: {$tarea->horas_estimadas} h | Real: {$tarea->horas_reales} h)."
                );
            } else {
                $etiquetaAnterior = Tarea::ESTADOS[$estadoAnterior] ?? $estadoAnterior;
                $proyecto->registrarHistorial(
                    $usuario,
                    'tarea_estado',
                    "{$usuario->nombre_completo} cambió el estado de la tarea \"{$tarea->nombre}\" de {$etiquetaAnterior} a {$tarea->etiquetaEstado()}."
                );
            }
        }

        if ((int) $asignadoAnteriorId !== (int) $tarea->asignado_a) {
            $nombreAsignado = $tarea->asignado?->nombre_completo ?? 'Sin asignar';
            $proyecto->registrarHistorial(
                $usuario,
                'tarea_asignada',
                "{$usuario->nombre_completo} asignó la tarea \"{$tarea->nombre}\" a {$nombreAsignado}."
            );
        }

        if ($estadoAnterior === $tarea->estado && (int) $asignadoAnteriorId === (int) $tarea->asignado_a) {
            $proyecto->registrarHistorial(
                $usuario,
                'tarea_actualizada',
                "{$usuario->nombre_completo} actualizó los detalles de la tarea \"{$tarea->nombre}\"."
            );
        }
    }
}
