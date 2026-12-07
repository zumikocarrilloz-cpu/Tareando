@extends('plantillas.principal')

@section('titulo', 'Editar tarea · ' . $tarea->nombre)

@section('contenido')
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('proyectos.mostrar', $proyecto) }}" class="text-[15px] font-bold text-tinta hover:underline">
                ← Volver a {{ $proyecto->nombre }}
            </a>
            <h1 class="mt-2 font-mano text-[38px] text-tinta leading-none">Editar tarea</h1>
        </div>

        <form method="POST" action="{{ route('proyectos.tareas.actualizar', [$proyecto, $tarea]) }}"
              class="rounded-lg border-[1.5px] border-tinta bg-blanco p-6 sm:p-8 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="nombre" class="block text-[15px] font-bold text-grafito mb-1.5">Nombre *</label>
                <input id="nombre" name="nombre" type="text" value="{{ old('nombre', $tarea->nombre) }}" required minlength="3" maxlength="150"
                       class="w-full rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2.5 text-[15px] text-grafito focus:outline-none focus:ring-2 focus:ring-amarillo">
                @error('nombre') <p class="mt-1 text-[15px] text-margen">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="descripcion" class="block text-[15px] font-bold text-grafito mb-1.5">Descripción *</label>
                <textarea id="descripcion" name="descripcion" rows="4" required minlength="3" maxlength="2000"
                          class="w-full rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2.5 text-[15px] text-grafito focus:outline-none focus:ring-2 focus:ring-amarillo">{{ old('descripcion', $tarea->descripcion) }}</textarea>
                @error('descripcion') <p class="mt-1 text-[15px] text-margen">{{ $message }}</p> @enderror
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="estado" class="block text-[15px] font-bold text-grafito mb-1.5">Status *</label>
                    <select id="estado" name="estado" required onchange="alternarHorasReales()"
                            class="w-full rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2.5 text-[15px] text-grafito focus:outline-none focus:ring-2 focus:ring-amarillo">
                        @foreach (\App\Models\Tarea::ESTADOS as $clave => $etiqueta)
                            @if ($clave !== \App\Models\Tarea::ESTADO_FINALIZADO || $esEncargado)
                                <option value="{{ $clave }}" @selected(old('estado', $tarea->estado) === $clave)>
                                    {{ $etiqueta }}
                                </option>
                            @endif
                        @endforeach
                    </select>
                    @error('estado') <p class="mt-1 text-[15px] text-margen">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="horas_estimadas" class="block text-[15px] font-bold text-grafito mb-1.5">Horas estimadas *</label>
                    <input id="horas_estimadas" name="horas_estimadas" type="number" step="0.1" min="0.1" max="9999.99"
                           value="{{ old('horas_estimadas', $tarea->horas_estimadas) }}" required
                           class="w-full rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2.5 text-[15px] text-grafito focus:outline-none focus:ring-2 focus:ring-amarillo">
                    @error('horas_estimadas') <p class="mt-1 text-[15px] text-margen">{{ $message }}</p> @enderror
                </div>
            </div>

            @if ($esEncargado)
                <div id="cajaHorasReales" class="{{ old('estado', $tarea->estado) === \App\Models\Tarea::ESTADO_FINALIZADO ? '' : 'hidden' }} rounded-lg border-[1.5px] border-tinta bg-papel p-4">
                    <label for="horas_reales" class="block text-[15px] font-bold text-grafito mb-1.5">
                        Horas reales invertidas *
                    </label>
                    <input id="horas_reales" name="horas_reales" type="number" step="0.1" min="0.1" max="9999.99"
                           value="{{ old('horas_reales', $tarea->horas_reales) }}"
                           placeholder="Ej. 5.5"
                           class="w-full rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2.5 text-[15px] text-grafito">
                    @error('horas_reales') <p class="mt-1 text-[15px] text-margen">{{ $message }}</p> @enderror
                </div>
            @endif

            <div>
                <label for="asignado_a" class="block text-[15px] font-bold text-grafito mb-1.5">Encargado</label>
                <select id="asignado_a" name="asignado_a"
                        class="w-full rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2.5 text-[15px] text-grafito focus:outline-none focus:ring-2 focus:ring-amarillo">
                    @if ($esEncargado)
                        <option value="">Sin asignar</option>
                        @foreach ($miembros as $miembro)
                            <option value="{{ $miembro->id }}" @selected((string) old('asignado_a', $tarea->asignado_a) === (string) $miembro->id)>
                                {{ $miembro->nombre_completo }} ({{ '@' . $miembro->nombre_usuario }})
                            </option>
                        @endforeach
                    @else
                        @if ($tarea->asignado && (int) $tarea->asignado_a !== (int) Auth::id())
                            <option value="{{ $tarea->asignado_a }}" @selected((string) old('asignado_a', $tarea->asignado_a) === (string) $tarea->asignado_a)>
                                {{ $tarea->asignado->nombre_completo }}
                            </option>
                        @else
                            <option value="" @selected((string) old('asignado_a', $tarea->asignado_a) === '')>Sin asignar</option>
                        @endif
                        <option value="{{ Auth::id() }}" @selected((string) old('asignado_a', $tarea->asignado_a) === (string) Auth::id())>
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
                    Guardar cambios
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    function alternarHorasReales() {
        const selectorEstado = document.getElementById('estado');
        const caja = document.getElementById('cajaHorasReales');
        const entrada = document.getElementById('horas_reales');
        if (!caja || !entrada) return;

        if (selectorEstado.value === 'finalizado') {
            caja.classList.remove('hidden');
            entrada.required = true;
        } else {
            caja.classList.add('hidden');
            entrada.required = false;
        }
    }
    alternarHorasReales();
</script>
@endpush
