@extends('plantillas.invitado')

@section('titulo', 'Crear cuenta')

@section('contenido')
    <div class="mb-6">
        <h2 class="font-mano text-[34px] text-tinta leading-tight">Crear cuenta</h2>
        <p class="mt-1 text-[15px] text-grafito/80">Completa tus datos para unirte al equipo.</p>
    </div>

    <form method="POST" action="{{ route('registro.guardar') }}" class="space-y-4">
        @csrf

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="nombre" class="block text-[15px] font-bold text-grafito mb-1">Nombre *</label>
                <input id="nombre" name="nombre" type="text" value="{{ old('nombre') }}" required minlength="2" maxlength="80"
                       placeholder="Ej. Laura"
                       class="w-full rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2 text-[15px] text-grafito focus:outline-none focus:ring-2 focus:ring-amarillo">
            </div>
            <div>
                <label for="apellido" class="block text-[15px] font-bold text-grafito mb-1">Apellido *</label>
                <input id="apellido" name="apellido" type="text" value="{{ old('apellido') }}" required minlength="2" maxlength="80"
                       placeholder="Ej. Méndez"
                       class="w-full rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2 text-[15px] text-grafito focus:outline-none focus:ring-2 focus:ring-amarillo">
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="nombre_usuario" class="block text-[15px] font-bold text-grafito mb-1">Nombre de usuario *</label>
                <input id="nombre_usuario" name="nombre_usuario" type="text" value="{{ old('nombre_usuario') }}" required minlength="3" maxlength="30"
                       placeholder="ej. laura_mendez"
                       class="w-full rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2 text-[15px] text-grafito focus:outline-none focus:ring-2 focus:ring-amarillo">
            </div>
            <div>
                <label for="telefono" class="block text-[15px] font-bold text-grafito mb-1">Teléfono *</label>
                <input id="telefono" name="telefono" type="tel" value="{{ old('telefono') }}" required minlength="7" maxlength="10" pattern="[0-9]{7,10}" inputmode="numeric"
                       oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10)"
                       title="Ingresa solo números, entre 7 y 10 dígitos"
                       placeholder="5512345678"
                       class="w-full rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2 text-[15px] text-grafito focus:outline-none focus:ring-2 focus:ring-amarillo">
            </div>
        </div>

        <div>
            <label for="correo" class="block text-[15px] font-bold text-grafito mb-1">Correo *</label>
            <input id="correo" name="correo" type="email" value="{{ old('correo') }}" required maxlength="150"
                   placeholder="laura@equipo.com"
                   class="w-full rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2 text-[15px] text-grafito focus:outline-none focus:ring-2 focus:ring-amarillo">
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="contrasena" class="block text-[15px] font-bold text-grafito mb-1">Contraseña *</label>
                <input id="contrasena" name="contrasena" type="password" required minlength="6"
                       placeholder="Mínimo 6 caracteres"
                       class="w-full rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2 text-[15px] text-grafito focus:outline-none focus:ring-2 focus:ring-amarillo">
            </div>
            <div>
                <label for="contrasena_confirmation" class="block text-[15px] font-bold text-grafito mb-1">Confirmar contraseña *</label>
                <input id="contrasena_confirmation" name="contrasena_confirmation" type="password" required minlength="6"
                       placeholder="Repite la contraseña"
                       class="w-full rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2 text-[15px] text-grafito focus:outline-none focus:ring-2 focus:ring-amarillo">
            </div>
        </div>

        <button type="submit" class="w-full btn-principal px-4 py-2.5 text-[15px] font-bold">
            Registrarme y entrar
        </button>
    </form>

    <p class="mt-6 text-[15px] text-grafito">
        ¿Ya tienes cuenta?
        <a href="{{ route('ingreso') }}" class="font-bold text-tinta underline underline-offset-4">Inicia sesión</a>
    </p>
@endsection
