@extends('plantillas.invitado')

@section('titulo', 'Iniciar sesión')

@section('contenido')
    <div class="mb-6">
        <h2 class="font-mano text-[34px] text-tinta leading-tight">Iniciar sesión</h2>
        <p class="mt-1 text-[15px] text-grafito/80">Ingresa con tu correo o nombre de usuario.</p>
    </div>

    <form method="POST" action="{{ route('ingreso.intentar') }}" class="space-y-5">
        @csrf

        <div>
            <label for="usuario_o_correo" class="block text-[15px] font-bold text-grafito mb-1.5">
                Correo o nombre de usuario
            </label>
            <input id="usuario_o_correo" name="usuario_o_correo" type="text" value="{{ old('usuario_o_correo') }}" required
                minlength="3" autofocus placeholder="ej. ana_lopez o ana@equipo.com"
                class="w-full rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2.5 text-[15px] text-grafito focus:outline-none focus:ring-2 focus:ring-amarillo">
            @error('usuario_o_correo')
                <p class="mt-1 text-[15px] text-margen">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="contrasena" class="block text-[15px] font-bold text-grafito mb-1.5">
                Contraseña
            </label>
            <input id="contrasena" name="contrasena" type="password" required placeholder="••••••••"
                class="w-full rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2.5 text-[15px] text-grafito focus:outline-none focus:ring-2 focus:ring-amarillo">
            @error('contrasena')
                <p class="mt-1 text-[15px] text-margen">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="inline-flex items-center gap-2 text-[15px] text-grafito cursor-pointer">
                <input type="checkbox" name="recordar" class="rounded border-tinta text-tinta accent-tinta">
                <span>Mantener sesión iniciada</span>
            </label>
        </div>

        <button type="submit" class="w-full btn-principal px-4 py-2.5 text-[15px] font-bold">
            Entrar al sistema
        </button>
    </form>

    <!--  <div class="mt-6 rounded-lg border-[1.5px] border-tinta bg-papel p-4 text-[15px] text-grafito space-y-1">
            <p class="font-bold text-tinta">Cuentas de demostración:</p>
            <p>Encargado: <span class="font-semibold">carlos@equipo.com</span> / <span class="font-semibold">password123</span></p>
            <p>Colaborador: <span class="font-semibold">ana@equipo.com</span> / <span class="font-semibold">password123</span></p>
        </div>-->

    <p class="mt-6 text-[15px] text-grafito">
        ¿Aún no tienes cuenta?
        <a href="{{ route('registro') }}" class="font-bold text-tinta underline underline-offset-4">Regístrate aquí</a>
    </p>
@endsection
