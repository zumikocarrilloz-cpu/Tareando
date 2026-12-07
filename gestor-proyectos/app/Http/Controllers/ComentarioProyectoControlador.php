<?php

namespace App\Http\Controllers;

use App\Models\ComentarioProyecto;
use App\Models\Proyecto;
use App\Support\ValidacionEspanol;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ComentarioProyectoControlador extends Controlador
{
    public function guardar(Request $solicitud, Proyecto $proyecto): RedirectResponse
    {
        $usuario = Auth::user();

        if (!$proyecto->esMiembro($usuario)) {
            abort(403, 'Solo el encargado o los colaboradores pueden publicar comentarios en este proyecto.');
        }

        $datosValidados = $solicitud->validate(
            [
                'tipo' => ['required', Rule::in(array_keys(ComentarioProyecto::TIPOS))],
                'contenido' => ['required', 'string', 'min:2', 'max:1000'],
            ],
            ValidacionEspanol::mensajes(),
            ValidacionEspanol::atributos()
        );

        $comentario = $proyecto->comentarios()->create([
            'usuario_id' => $usuario->id,
            'tipo' => $datosValidados['tipo'],
            'contenido' => $datosValidados['contenido'],
        ]);

        $etiqueta = $comentario->etiquetaTipo();
        $proyecto->registrarHistorial(
            $usuario,
            'comentario_agregado',
            "{$usuario->nombre_completo} publicó una {$etiqueta} en el proyecto."
        );

        return redirect(route('proyectos.mostrar', $proyecto) . '#comentarios')
            ->with('exito', 'Comentario rápido publicado.');
    }

    public function eliminar(Proyecto $proyecto, ComentarioProyecto $comentario): RedirectResponse
    {
        $usuario = Auth::user();

        if ((int) $comentario->proyecto_id !== (int) $proyecto->id) {
            abort(404);
        }

        if (!$proyecto->esMiembro($usuario) || ((int) $comentario->usuario_id !== (int) $usuario->id && !$proyecto->esEncargado($usuario))) {
            abort(403, 'No tienes permiso para eliminar este comentario.');
        }

        $comentario->delete();

        $proyecto->registrarHistorial(
            $usuario,
            'comentario_eliminado',
            "{$usuario->nombre_completo} eliminó un comentario del proyecto."
        );

        return redirect(route('proyectos.mostrar', $proyecto) . '#comentarios')
            ->with('exito', 'Comentario eliminado.');
    }
}
