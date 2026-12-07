@extends('plantillas.principal')

@section('titulo', 'Editar proyecto')

@section('contenido')
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('proyectos.mostrar', $proyecto) }}" class="text-[15px] font-bold text-tinta hover:underline">← Volver al proyecto</a>
            <h1 class="mt-2 font-mano text-[38px] text-tinta leading-none">Editar proyecto</h1>
        </div>

        @php
            $tareasPendientes = $proyecto->cantidadTareasPendientes();
        @endphp

        @if ($tareasPendientes > 0)
            <div class="mb-5 rounded-lg border-[1.5px] border-tinta bg-amarillo/50 px-4 py-3 text-[15px] text-grafito">
                Faltan <strong>{{ $tareasPendientes }}</strong> tarea(s) por finalizar antes de cerrar el proyecto.
            </div>
        @endif

        <form method="POST" action="{{ route('proyectos.actualizar', $proyecto) }}"
              class="rounded-lg border-[1.5px] border-tinta bg-blanco p-6 sm:p-8 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="nombre" class="block text-[15px] font-bold text-grafito mb-1.5">Nombre de proyecto *</label>
                <input id="nombre" name="nombre" type="text" value="{{ old('nombre', $proyecto->nombre) }}" required minlength="3" maxlength="150"
                       class="w-full rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2.5 text-[15px] text-grafito focus:outline-none focus:ring-2 focus:ring-amarillo">
                @error('nombre') <p class="mt-1 text-[15px] text-margen">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="descripcion" class="block text-[15px] font-bold text-grafito mb-1.5">Descripción *</label>
                <textarea id="descripcion" name="descripcion" rows="4" required minlength="5" maxlength="2000"
                          class="w-full rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2.5 text-[15px] text-grafito focus:outline-none focus:ring-2 focus:ring-amarillo">{{ old('descripcion', $proyecto->descripcion) }}</textarea>
                @error('descripcion') <p class="mt-1 text-[15px] text-margen">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="estado" class="block text-[15px] font-bold text-grafito mb-1.5">Status *</label>
                <select id="estado" name="estado" required
                        class="w-full rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2.5 text-[15px] text-grafito focus:outline-none focus:ring-2 focus:ring-amarillo">
                    @foreach (\App\Models\Proyecto::ESTADOS as $clave => $etiqueta)
                        <option value="{{ $clave }}"
                                @selected(old('estado', $proyecto->estado) === $clave)
                                @disabled($clave === \App\Models\Proyecto::ESTADO_FINALIZADO && $tareasPendientes > 0)>
                            {{ $etiqueta }}
                            @if ($clave === \App\Models\Proyecto::ESTADO_FINALIZADO && $tareasPendientes > 0)
                                (Faltan {{ $tareasPendientes }} tarea(s))
                            @endif
                        </option>
                    @endforeach
                </select>
                @error('estado') <p class="mt-1 text-[15px] text-margen">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('proyectos.mostrar', $proyecto) }}"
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
