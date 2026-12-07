<?php

namespace App\Http\Controllers;

use App\Models\HistorialProyecto;
use App\Models\Proyecto;
use App\Models\Tarea;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PanelControlador extends Controlador
{
    public function inicio(): View
    {
        $usuario = Auth::user();

        $idsProyectosAccesibles = Proyecto::accesiblesPor($usuario)->pluck('id');

        $proyectos = Proyecto::whereIn('id', $idsProyectosAccesibles)
            ->with(['encargado', 'colaboradores'])
            ->withCount([
                'tareas',
                'tareas as tareas_completadas_count' => fn ($q) => $q->where('estado', Tarea::ESTADO_FINALIZADO),
            ])
            ->latest()
            ->get();

        $misTareas = Tarea::whereIn('proyecto_id', $idsProyectosAccesibles)
            ->where('asignado_a', $usuario->id)
            ->with(['proyecto'])
            ->orderByRaw("CASE estado WHEN 'en_proceso' THEN 1 WHEN 'en_revision' THEN 2 WHEN 'agendado' THEN 3 ELSE 4 END")
            ->latest()
            ->take(8)
            ->get();

        $historialesRecientes = HistorialProyecto::whereIn('proyecto_id', $idsProyectosAccesibles)
            ->with(['usuario', 'proyecto'])
            ->latest('created_at')
            ->latest('id')
            ->take(8)
            ->get();

        $horasTareas = Tarea::whereIn('proyecto_id', $idsProyectosAccesibles)
            ->selectRaw('COALESCE(SUM(horas_estimadas), 0) as total_estimadas, COALESCE(SUM(horas_reales), 0) as total_reales')
            ->first();

        $estadisticas = [
            'total_proyectos' => $proyectos->count(),
            'proyectos_activos' => $proyectos->where('estado', Proyecto::ESTADO_EN_PROCESO)->count(),
            'proyectos_finalizados' => $proyectos->where('estado', Proyecto::ESTADO_FINALIZADO)->count(),
            'tareas_pendientes' => Tarea::whereIn('proyecto_id', $idsProyectosAccesibles)
                ->where('asignado_a', $usuario->id)
                ->where('estado', '!=', Tarea::ESTADO_FINALIZADO)
                ->count(),
            'horas_estimadas' => (float) ($horasTareas->total_estimadas ?? 0),
            'horas_reales' => (float) ($horasTareas->total_reales ?? 0),
        ];

        return view('panel', compact('proyectos', 'misTareas', 'historialesRecientes', 'estadisticas'));
    }
}
