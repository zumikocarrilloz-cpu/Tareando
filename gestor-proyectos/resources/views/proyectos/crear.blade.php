@extends('plantillas.principal')

@section('titulo', 'Crear proyecto')

@section('contenido')
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('proyectos.indice') }}" class="text-[15px] font-bold text-tinta hover:underline">← Volver a proyectos</a>
            <h1 class="mt-2 font-mano text-[38px] text-tinta leading-none">Nuevo proyecto</h1>
            <p class="text-[15px] text-grafito/80 mt-1">Quedarás asignado como encargado.</p>
        </div>

        <form method="POST" action="{{ route('proyectos.guardar') }}"
              class="rounded-lg border-[1.5px] border-tinta bg-blanco p-6 sm:p-8 space-y-5">
            @csrf

            <div>
                <label for="nombre" class="block text-[15px] font-bold text-grafito mb-1.5">Nombre de proyecto *</label>
                <input id="nombre" name="nombre" type="text" value="{{ old('nombre') }}" required minlength="3" maxlength="150"
                       placeholder="Ej. Plataforma de Ventas Web"
                       class="w-full rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2.5 text-[15px] text-grafito focus:outline-none focus:ring-2 focus:ring-amarillo">
                @error('nombre') <p class="mt-1 text-[15px] text-margen">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="descripcion" class="block text-[15px] font-bold text-grafito mb-1.5">Descripción *</label>
                <textarea id="descripcion" name="descripcion" rows="4" required minlength="5" maxlength="2000"
                          placeholder="Describe el objetivo del proyecto..."
                          class="w-full rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2.5 text-[15px] text-grafito focus:outline-none focus:ring-2 focus:ring-amarillo">{{ old('descripcion') }}</textarea>
                @error('descripcion') <p class="mt-1 text-[15px] text-margen">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="estado" class="block text-[15px] font-bold text-grafito mb-1.5">Status *</label>
                <select id="estado" name="estado" required
                        class="w-full rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2.5 text-[15px] text-grafito focus:outline-none focus:ring-2 focus:ring-amarillo">
                    <option value="agendado" @selected(old('estado', 'agendado') === 'agendado')>Agendado</option>
                    <option value="en_proceso" @selected(old('estado') === 'en_proceso')>En proceso</option>
                </select>
                @error('estado') <p class="mt-1 text-[15px] text-margen">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-[15px] font-bold text-grafito mb-2">Colaboradores</label>
                <div class="max-h-48 overflow-y-auto rounded-lg border-[1.5px] border-tinta bg-white divide-y divide-renglon">
                    @forelse ($usuarios as $miembro)
                        <label class="flex items-center justify-between px-3.5 py-2.5 text-[15px] hover:bg-papel cursor-pointer">
                            <div class="flex items-center gap-2.5">
                                <input type="checkbox" name="colaboradores[]" value="{{ $miembro->id }}"
                                       @checked(in_array($miembro->id, old('colaboradores', [])))
                                       class="rounded border-tinta text-tinta accent-tinta">
                                <span class="font-semibold text-grafito">{{ $miembro->nombre_completo }}</span>
                            </div>
                            <span class="text-[15px] text-grafito/70">{{ '@' . $miembro->nombre_usuario }}</span>
                        </label>
                    @empty
                        <p class="p-4 text-[15px] text-grafito/75">No hay otros usuarios registrados.</p>
                    @endforelse
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('proyectos.indice') }}"
                   class="rounded-lg border-[1.5px] border-grafito bg-white px-4 py-2.5 text-[15px] font-semibold text-grafito">
                    Cancelar
                </a>
                <button type="submit" class="btn-principal px-5 py-2.5 text-[15px] font-bold">
                    Guardar proyecto
                </button>
            </div>
        </form>
    </div>
@endsection
