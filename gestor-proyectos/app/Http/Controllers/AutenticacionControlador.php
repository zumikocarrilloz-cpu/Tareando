<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Support\ValidacionEspanol;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AutenticacionControlador extends Controlador
{
    public function mostrarIngreso(): View
    {
        return view('autenticacion.ingresar');
    }

    public function ingresar(Request $solicitud): RedirectResponse
    {
        $credenciales = $solicitud->validate(
            [
                'usuario_o_correo' => ['required', 'string', 'min:3', 'max:150'],
                'contrasena' => ['required', 'string'],
            ],
            ValidacionEspanol::mensajes(),
            ValidacionEspanol::atributos()
        );

        $campo = filter_var($credenciales['usuario_o_correo'], FILTER_VALIDATE_EMAIL)
            ? 'correo'
            : 'nombre_usuario';
        $recordar = $solicitud->boolean('recordar');

        if (Auth::attempt([$campo => $credenciales['usuario_o_correo'], 'password' => $credenciales['contrasena']], $recordar)) {
            $solicitud->session()->regenerate();

            return redirect()->intended(route('panel'))
                ->with('exito', 'Bienvenido de nuevo, ' . Auth::user()->nombre_completo . '.');
        }

        return back()
            ->withErrors(['usuario_o_correo' => 'Las credenciales no coinciden con nuestros registros.'])
            ->onlyInput('usuario_o_correo');
    }

    public function mostrarRegistro(): View
    {
        return view('autenticacion.registrar');
    }

    public function registrar(Request $solicitud): RedirectResponse
    {
        $datosValidados = $solicitud->validate(
            ValidacionEspanol::reglasUsuario(),
            ValidacionEspanol::mensajes(),
            ValidacionEspanol::atributos()
        );

        $usuario = Usuario::create($datosValidados);

        Auth::login($usuario);
        $solicitud->session()->regenerate();

        return redirect()->route('panel')
            ->with('exito', 'Cuenta creada correctamente. ¡Bienvenido, ' . $usuario->nombre_completo . '!');
    }

    public function salir(Request $solicitud): RedirectResponse
    {
        Auth::logout();

        $solicitud->session()->invalidate();
        $solicitud->session()->regenerateToken();

        return redirect()->route('ingreso')
            ->with('exito', 'Sesión cerrada correctamente.');
    }
}
