<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\Usuario;
use App\Support\ValidacionEspanol;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UsuarioControlador extends Controlador
{
    public function indice(Request $solicitud): View
    {
        $busqueda = trim((string) $solicitud->query('buscar', ''));

        $usuarios = Usuario::query()
            ->withCount(['proyectosEncargados', 'proyectosColaborando', 'tareasAsignadas'])
            ->when($busqueda !== '', function ($consulta) use ($busqueda) {
                $consulta->where(function ($q) use ($busqueda) {
                    $q->where('nombre', 'like', "%{$busqueda}%")
                        ->orWhere('apellido', 'like', "%{$busqueda}%")
                        ->orWhere('nombre_usuario', 'like', "%{$busqueda}%")
                        ->orWhere('correo', 'like', "%{$busqueda}%")
                        ->orWhere('telefono', 'like', "%{$busqueda}%");
                });
            })
            ->orderBy('nombre')
            ->orderBy('apellido')
            ->paginate(12)
            ->withQueryString();

        return view('usuarios.indice', compact('usuarios', 'busqueda'));
    }

    public function crear(): View
    {
        return view('usuarios.crear');
    }

    public function guardar(Request $solicitud): RedirectResponse
    {
        $datosValidados = $solicitud->validate(
            ValidacionEspanol::reglasUsuario(),
            ValidacionEspanol::mensajes(),
            ValidacionEspanol::atributos()
        );

        $usuario = Usuario::create($datosValidados);

        return redirect()->route('usuarios.indice')
            ->with('exito', "Usuario {$usuario->nombre_completo} creado correctamente.");
    }

    public function mostrar(Usuario $usuario): View
    {
        $usuario->loadCount(['proyectosEncargados', 'proyectosColaborando', 'tareasAsignadas']);

        $proyectosCompartidos = Proyecto::accesiblesPor(Auth::user())
            ->where(function ($consulta) use ($usuario) {
                $consulta->where('encargado_id', $usuario->id)
                    ->orWhereHas('colaboradores', fn ($sub) => $sub->where('usuarios.id', $usuario->id));
            })
            ->with(['encargado'])
            ->withCount('tareas')
            ->latest()
            ->get();

        return view('usuarios.mostrar', compact('usuario', 'proyectosCompartidos'));
    }

    public function editar(Usuario $usuario): View
    {
        return view('usuarios.editar', compact('usuario'));
    }

    public function actualizar(Request $solicitud, Usuario $usuario): RedirectResponse
    {
        $datosValidados = $solicitud->validate(
            ValidacionEspanol::reglasUsuario($usuario->id, contrasenaObligatoria: false),
            ValidacionEspanol::mensajes(),
            ValidacionEspanol::atributos()
        );

        if (empty($datosValidados['contrasena'])) {
            unset($datosValidados['contrasena']);
        }

        $usuario->update($datosValidados);

        return redirect()->route('usuarios.mostrar', $usuario)
            ->with('exito', "Información de {$usuario->nombre_completo} actualizada correctamente.");
    }

    public function eliminar(Usuario $usuario): RedirectResponse
    {
        if ((int) Auth::id() === (int) $usuario->id) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta mientras tienes la sesión iniciada.');
        }

        if ($usuario->proyectosEncargados()->exists()) {
            return back()->with('error', 'No se puede eliminar este usuario porque es encargado de uno o más proyectos.');
        }

        $nombreCompleto = $usuario->nombre_completo;
        $usuario->delete();

        return redirect()->route('usuarios.indice')
            ->with('exito', "Usuario {$nombreCompleto} eliminado correctamente.");
    }
}
