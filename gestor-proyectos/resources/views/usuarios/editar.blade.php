@extends('plantillas.principal')

@section('titulo', 'Editar usuario')

@section('contenido')
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('usuarios.mostrar', $usuario) }}" class="text-[15px] font-bold text-tinta hover:underline">← Volver al perfil</a>
            <h1 class="mt-2 font-mano text-[38px] text-tinta leading-none">Editar a {{ $usuario->nombre_completo }}</h1>
        </div>

        <form method="POST" action="{{ route('usuarios.actualizar', $usuario) }}"
              class="rounded-lg border-[1.5px] border-tinta bg-blanco p-6 sm:p-8 space-y-5">
            @csrf
            @method('PUT')

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="nombre" class="block text-[15px] font-bold text-grafito mb-1.5">Nombre *</label>
                    <input id="nombre" name="nombre" type="text" value="{{ old('nombre', $usuario->nombre) }}" required minlength="2" maxlength="80"
                           class="w-full rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2.5 text-[15px] text-grafito focus:outline-none focus:ring-2 focus:ring-amarillo">
                    @error('nombre') <p class="mt-1 text-[15px] text-margen">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="apellido" class="block text-[15px] font-bold text-grafito mb-1.5">Apellido *</label>
                    <input id="apellido" name="apellido" type="text" value="{{ old('apellido', $usuario->apellido) }}" required minlength="2" maxlength="80"
                           class="w-full rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2.5 text-[15px] text-grafito focus:outline-none focus:ring-2 focus:ring-amarillo">
                    @error('apellido') <p class="mt-1 text-[15px] text-margen">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="nombre_usuario" class="block text-[15px] font-bold text-grafito mb-1.5">Nombre de usuario *</label>
                    <input id="nombre_usuario" name="nombre_usuario" type="text" value="{{ old('nombre_usuario', $usuario->nombre_usuario) }}" required minlength="3" maxlength="30"
                           class="w-full rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2.5 text-[15px] text-grafito focus:outline-none focus:ring-2 focus:ring-amarillo">
                    @error('nombre_usuario') <p class="mt-1 text-[15px] text-margen">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="telefono" class="block text-[15px] font-bold text-grafito mb-1.5">Teléfono *</label>
                    <input id="telefono" name="telefono" type="tel" value="{{ old('telefono', $usuario->telefono) }}" required minlength="7" maxlength="10" pattern="[0-9]{7,10}" inputmode="numeric"
                           oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10)"
                           title="Ingresa solo números, entre 7 y 10 dígitos"
                           class="w-full rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2.5 text-[15px] text-grafito focus:outline-none focus:ring-2 focus:ring-amarillo">
                    @error('telefono') <p class="mt-1 text-[15px] text-margen">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="correo" class="block text-[15px] font-bold text-grafito mb-1.5">Correo *</label>
                <input id="correo" name="correo" type="email" value="{{ old('correo', $usuario->correo) }}" required maxlength="150"
                       class="w-full rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2.5 text-[15px] text-grafito focus:outline-none focus:ring-2 focus:ring-amarillo">
                @error('correo') <p class="mt-1 text-[15px] text-margen">{{ $message }}</p> @enderror
            </div>

            <div class="grid sm:grid-cols-2 gap-4 pt-2 border-t border-renglon">
                <div>
                    <label for="contrasena" class="block text-[15px] font-bold text-grafito mb-1.5">Nueva contraseña (opcional)</label>
                    <input id="contrasena" name="contrasena" type="password" minlength="6"
                           class="w-full rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2.5 text-[15px] text-grafito focus:outline-none focus:ring-2 focus:ring-amarillo">
                    @error('contrasena') <p class="mt-1 text-[15px] text-margen">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="contrasena_confirmation" class="block text-[15px] font-bold text-grafito mb-1.5">Confirmar nueva contraseña</label>
                    <input id="contrasena_confirmation" name="contrasena_confirmation" type="password" minlength="6"
                           class="w-full rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2.5 text-[15px] text-grafito focus:outline-none focus:ring-2 focus:ring-amarillo">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('usuarios.mostrar', $usuario) }}"
                   class="rounded-lg border-[1.5px] border-grafito bg-white px-4 py-2.5 text-[15px] font-semibold text-grafito">
                    Cancelar
                </a>
                <button type="submit" class="btn-principal px-5 py-2.5 text-[15px] font-bold">
                    Guardar cambios
                </button>
            </div>
        </form>
    </div>
@endsection
