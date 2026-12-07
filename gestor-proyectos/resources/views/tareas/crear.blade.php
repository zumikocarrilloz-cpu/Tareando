@extends('plantillas.principal')

@section('titulo', 'Nueva tarea · ' . $proyecto->nombre)

@section('contenido')
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('proyectos.mostrar', $proyecto) }}" class="text-[15px] font-bold text-tinta hover:underline">
                ← Volver a {{ $proyecto->nombre }}
            </a>
            <h1 class="mt-2 font-mano text-[38px] text-tinta leading-none">Nueva tarea</h1>
        </div>

        <form method="POST" action="{{ route('proyectos.tareas.guardar', $proyecto) }}"
              class="rounded-lg border-[1.5px] border-tinta bg-blanco p-6 sm:p-8 space-y-5">
            @csrf

            <div>
                <label for="nombre" class="block text-[15px] font-bold text-grafito mb-1.5">Nombre *</label>
                <input id="nombre" name="nombre" type="text" value="{{ old('nombre') }}" required minlength="3" maxlength="150"
                       placeholder="Ej. Diseñar módulo de autenticación"
                       class="w-full rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2.5 text-[15px] text-grafito focus:outline-none focus:ring-2 focus:ring-amarillo">
                @error('nombre') <p class="mt-1 text-[15px] text-margen">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="descripcion" class="block text-[15px] font-bold text-grafito mb-1.5">Descripción *</label>
                <textarea id="descripcion" name="descripcion" rows="4" required minlength="3" maxlength="2000"
                          placeholder="Detalla qué debe lograrse..."
                          class="w-full rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2.5 text-[15px] text-grafito focus:outline-none focus:ring-2 focus:ring-amarillo">{{ old('descripcion') }}</textarea>
                @error('descripcion') <p class="mt-1 text-[15px] text-margen">{{ $message }}</p> @enderror
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="estado" class="block text-[15px] font-bold text-grafito mb-1.5">Status *</label>
                    <select id="estado" name="estado" required
                            class="w-full rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2.5 text-[15px] text-grafito focus:outline-none focus:ring-2 focus:ring-amarillo">
                        <option value="agendado" @selected(old('estado', 'agendado') === 'agendado')>Agendado</option>
                        <option value="en_proceso" @selected(old('estado') === 'en_proceso')>En proceso</option>
                        <option value="en_revision" @selected(old('estado') === 'en_revision')>En revisión</option>
                    </select>
                    @error('estado') <p class="mt-1 text-[15px] text-margen">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="horas_estimadas" class="block text-[15px] font-bold text-grafito mb-1.5">Horas estimadas *</label>
                    <input id="horas_estimadas" name="horas_estimadas" type="number" step="0.1" min="0.1" max="9999.99"
                           value="{{ old('horas_estimadas') }}" required placeholder="Ej. 4.0"
                           class="w-full rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2.5 text-[15px] text-grafito focus:outline-none focus:ring-2 focus:ring-amarillo">
                    @error('horas_estimadas') <p class="mt-1 text-[15px] text-margen">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="asignado_a" class="block text-[15px] font-bold text-grafito mb-1.5">Encargado</label>
                <select id="asignado_a" name="asignado_a"
                        class="w-full rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2.5 text-[15px] text-grafito focus:outline-none focus:ring-2 focus:ring-amarillo">
                    <option value="">Sin asignar</option>
                    @if ($esEncargado)
                        @foreach ($miembros as $miembro)
                            <option value="{{ $miembro->id }}" @selected((string) old('asignado_a') === (string) $miembro->id)>
                                {{ $miembro->nombre_completo }} ({{ '@' . $miembro->nombre_usuario }})
                            </option>
                        @endforeach
                    @else
                        <option value="{{ Auth::id() }}" @selected((string) old('asignado_a') === (string) Auth::id())>
                            {{ Auth::user()->nombre_completo }} (Asignarme a mí mismo)
                        </option>
                    @endif
                </select>
                @error('asignado_a') <p class="mt-1 text-[15px] text-margen">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('proyectos.mostrar', $proyecto) }}"
                   class="rounded-lg border-[1.5px] border-grafito bg-white px-4 py-2.5 text-[15px] font-semibold text-grafito">
                    Cancelar
                </a>
                <button type="submit" class="btn-principal px-5 py-2.5 text-[15px] font-bold">
                    Guardar tarea
                </button>
            </div>
        </form>
    </div>
@endsection
