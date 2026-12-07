@extends('plantillas.principal')

@section('titulo', $proyecto->nombre)

@section('contenido')
    @php
        $esEncargado = $proyecto->esEncargado(Auth::user());
        $totalTareas = $conteoTareas['total'];
        $tareasHechas = $conteoTareas[\App\Models\Tarea::ESTADO_FINALIZADO];
        $progreso = $totalTareas > 0 ? round(($tareasHechas / $totalTareas) * 100) : 0;
        $tareasPendientes = $totalTareas - $tareasHechas;
        $diferenciaHoras = round($totalReales - $estimadasFinalizadas, 2);
    @endphp

    <div class="rounded-lg border-[1.5px] border-tinta bg-blanco p-6 mb-8">
        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
            <div class="space-y-2">
                <div class="flex items-center gap-2.5 flex-wrap text-[15px]">
                    <a href="{{ route('proyectos.indice') }}" class="font-bold text-tinta hover:underline">Proyectos</a>
                    <span class="text-grafito/40">/</span>
                    @include('parciales.insignia-estado', ['estado' => $proyecto->estado, 'tipo' => 'proyecto'])
                    <span class="text-grafito/75 font-semibold">{{ $esEncargado ? 'Encargado' : 'Colaborador' }}</span>
                </div>
                <h1 class="font-mano text-[38px] sm:text-[44px] text-tinta leading-none">{{ $proyecto->nombre }}</h1>
                <p class="text-[15px] text-grafito/85 max-w-3xl">{{ $proyecto->descripcion }}</p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="{{ route('proyectos.tareas.crear', $proyecto) }}" class="btn-principal px-4 py-2 text-[15px] font-bold">
                    + Nueva tarea
                </a>
                <a href="{{ route('proyectos.historial', $proyecto) }}" class="btn-secundario px-3.5 py-2 text-[15px] font-bold">
                    Historial
                </a>

                @if ($esEncargado)
                    <a href="{{ route('proyectos.editar', $proyecto) }}"
                       class="rounded-lg border-[1.5px] border-tinta bg-papel px-3.5 py-2 text-[15px] font-bold text-tinta hover:bg-amarillo/50">
                        Editar
                    </a>
                    <form method="POST" action="{{ route('proyectos.eliminar', $proyecto) }}"
                          onsubmit="return confirm('¿Seguro que deseas eliminar el proyecto {{ $proyecto->nombre }} y todas sus tareas?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="rounded-lg border-[1.5px] border-margen bg-white px-3.5 py-2 text-[15px] font-bold text-margen hover:bg-margen hover:text-white transition">
                            Eliminar
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <div class="mt-6 pt-4 border-t border-renglon flex flex-wrap items-center justify-between gap-6 text-[15px]">
            <div class="flex flex-wrap items-center gap-6">
                <div class="min-w-[180px]">
                    <div class="flex items-center justify-between mb-1">
                        <span class="font-semibold text-grafito">Progreso</span>
                        <span class="font-bold text-tinta">{{ $tareasHechas }}/{{ $totalTareas }} ({{ $progreso }}%)</span>
                    </div>
                    <div class="h-2 w-full rounded-lg bg-stone-200 overflow-hidden">
                        <div class="h-full bg-tinta" style="width: {{ $progreso }}%"></div>
                    </div>
                </div>

                <div>
                    <span class="text-grafito/70">Estimadas:</span>
                    <strong class="text-grafito">{{ number_format($totalEstimadas, 1) }} h</strong>
                </div>
                <div>
                    <span class="text-grafito/70">Reales:</span>
                    <strong class="text-emerald-700">{{ number_format($totalReales, 1) }} h</strong>
                </div>
                @if ($tareasHechas > 0)
                    <div>
                        <span class="text-grafito/70">Variación:</span>
                        <strong class="{{ $diferenciaHoras > 0 ? 'text-margen' : 'text-emerald-700' }}">
                            {{ $diferenciaHoras > 0 ? '+' . number_format($diferenciaHoras, 1) : number_format($diferenciaHoras, 1) }} h
                        </strong>
                    </div>
                @endif
            </div>

            <div>
                @if ($esEncargado && $proyecto->estado !== \App\Models\Proyecto::ESTADO_FINALIZADO)
                    @if ($tareasPendientes === 0)
                        <form method="POST" action="{{ route('proyectos.actualizar', $proyecto) }}">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="nombre" value="{{ $proyecto->nombre }}">
                            <input type="hidden" name="descripcion" value="{{ $proyecto->descripcion }}">
                            <input type="hidden" name="estado" value="finalizado">
                            <button type="submit" class="btn-principal px-4 py-2 text-[15px] font-bold">
                                Finalizar proyecto
                            </button>
                        </form>
                    @else
                        <span class="rounded-lg border-[1.5px] border-tinta bg-amarillo/60 px-3 py-1.5 text-[15px] font-semibold text-grafito">
                            Faltan {{ $tareasPendientes }} tarea(s) para finalizar
                        </span>
                    @endif
                @endif
            </div>
        </div>
    </div>

    {{-- Tareas agrupadas por status en columnas simples --}}
    <section class="mb-10">
        <div class="mb-4">
            <h2 class="font-mano text-[30px] text-tinta leading-none">Tareas del proyecto</h2>
        </div>

        <div class="flex lg:grid lg:grid-cols-4 gap-4 overflow-x-auto pb-3 -mx-4 px-4 lg:mx-0 lg:px-0">
            @foreach (\App\Models\Tarea::ESTADOS as $claveEstado => $etiquetaEstado)
                @php
                    $tareasColumna = $tareas->where('estado', $claveEstado);
                @endphp
                <div class="min-w-[270px] lg:min-w-0 flex flex-col rounded-lg border-[1.5px] border-tinta bg-blanco p-3.5">
                    <div class="pb-2.5 mb-3 border-b border-renglon flex items-center justify-between">
                        <h3 class="font-bold text-[15px] text-tinta">{{ $etiquetaEstado }}</h3>
                        <span class="font-bold text-[15px] text-grafito/75">{{ $conteoTareas[$claveEstado] }}</span>
                    </div>

                    <div class="space-y-3 flex-1">
                        @forelse ($tareasColumna as $tarea)
                            @php
                                $orden = \App\Models\Tarea::ORDEN_ESTADOS;
                                $indice = array_search($tarea->estado, $orden, true);
                                $estadoAnterior = ($indice !== false && $indice > 0) ? $orden[$indice - 1] : null;
                                $estadoSiguiente = ($indice !== false && $indice < count($orden) - 1) ? $orden[$indice + 1] : null;
                            @endphp
                            <div class="rounded-lg border-[1.5px] border-renglon bg-papel p-3.5 space-y-2.5">
                                <div class="flex items-start justify-between gap-2">
                                    <a href="{{ route('proyectos.tareas.mostrar', [$proyecto, $tarea]) }}"
                                       class="text-[15px] font-bold text-tinta hover:underline leading-snug">
                                        {{ $tarea->nombre }}
                                    </a>

                                    <div class="flex items-center gap-1.5 shrink-0 text-[15px]">
                                        @if (!$tarea->estaFinalizada() || $esEncargado)
                                            <a href="{{ route('proyectos.tareas.editar', [$proyecto, $tarea]) }}"
                                               class="font-semibold text-tinta hover:underline">
                                                Editar
                                            </a>
                                        @endif
                                        @if ($esEncargado || ((int) $tarea->creado_por === (int) Auth::id() && !$tarea->estaFinalizada()))
                                            <form method="POST" action="{{ route('proyectos.tareas.eliminar', [$proyecto, $tarea]) }}"
                                                  onsubmit="return confirm('¿Eliminar la tarea {{ $tarea->nombre }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="font-bold text-margen hover:underline">✕</button>
                                            </form>
                                        @endif
                                    </div>
                                </div>

                                <p class="text-[15px] text-grafito/80 line-clamp-2">{{ $tarea->descripcion }}</p>

                                <div class="flex items-center justify-between text-[15px] text-grafito pt-2 border-t border-renglon">
                                    <span class="truncate pr-2">
                                        {{ $tarea->asignado?->nombre ?? 'Sin asignar' }}
                                    </span>
                                    <span class="font-semibold shrink-0">
                                        {{ number_format($tarea->horas_estimadas, 1) }} h
                                    </span>
                                </div>

                                @if (!$tarea->estaFinalizada() && (int) $tarea->asignado_a !== (int) Auth::id())
                                    <form method="POST" action="{{ route('proyectos.tareas.autoasignar', [$proyecto, $tarea]) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="w-full rounded-lg border-[1.5px] border-tinta bg-white py-1 text-[15px] font-semibold text-tinta hover:bg-amarillo/50">
                                            Asignarme
                                        </button>
                                    </form>
                                @endif

                                <div class="flex flex-wrap items-center gap-1.5 pt-1">
                                    @if ($estadoAnterior && (!$tarea->estaFinalizada() || $esEncargado))
                                        <form method="POST" action="{{ route('proyectos.tareas.estado', [$proyecto, $tarea]) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="estado" value="{{ $estadoAnterior }}">
                                            <button type="submit"
                                                    class="rounded-lg border border-grafito bg-white px-2.5 py-1 text-[15px] font-semibold text-grafito hover:bg-stone-100">
                                                ← {{ \App\Models\Tarea::ESTADOS[$estadoAnterior] }}
                                            </button>
                                        </form>
                                    @endif

                                    @if ($estadoSiguiente && $estadoSiguiente !== \App\Models\Tarea::ESTADO_FINALIZADO)
                                        <form method="POST" action="{{ route('proyectos.tareas.estado', [$proyecto, $tarea]) }}" class="ml-auto">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="estado" value="{{ $estadoSiguiente }}">
                                            <button type="submit"
                                                    class="rounded-lg bg-tinta px-2.5 py-1 text-[15px] font-semibold text-white hover:bg-grafito">
                                                {{ \App\Models\Tarea::ESTADOS[$estadoSiguiente] }} →
                                            </button>
                                        </form>
                                    @endif

                                    @if ($estadoSiguiente === \App\Models\Tarea::ESTADO_FINALIZADO)
                                        @if ($esEncargado)
                                            <button type="button"
                                                    onclick="abrirModalFinalizar('{{ route('proyectos.tareas.estado', [$proyecto, $tarea]) }}', '{{ addslashes($tarea->nombre) }}', '{{ $tarea->horas_estimadas }}')"
                                                    class="ml-auto rounded-lg border-[1.5px] border-emerald-700 bg-emerald-100 px-2.5 py-1 text-[15px] font-bold text-emerald-900 hover:bg-emerald-200">
                                                Finalizar
                                            </button>
                                        @else
                                            <span class="ml-auto text-[15px] text-grafito/60">Solo encargado</span>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="text-[15px] text-grafito/60 text-center py-6">Sin tareas</p>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <div class="grid lg:grid-cols-12 gap-8 items-start">
        <section class="lg:col-span-4 rounded-lg border-[1.5px] border-tinta bg-blanco p-5">
            <h2 class="font-mano text-[28px] text-tinta leading-none pb-3 border-b border-renglon mb-4">Colaboradores</h2>

            <div class="divide-y divide-renglon text-[15px]">
                <div class="py-2.5">
                    <p class="font-bold text-grafito">{{ $proyecto->encargado->nombre_completo }}</p>
                    <p class="text-tinta font-semibold">Encargado · {{ '@' . $proyecto->encargado->nombre_usuario }}</p>
                </div>

                @forelse ($proyecto->colaboradores as $colaborador)
                    <div class="flex items-center justify-between py-2.5">
                        <div class="min-w-0">
                            <p class="font-semibold text-grafito truncate">{{ $colaborador->nombre_completo }}</p>
                            <p class="text-grafito/70 truncate">{{ '@' . $colaborador->nombre_usuario }}</p>
                        </div>

                        @if ($esEncargado)
                            <form method="POST" action="{{ route('proyectos.colaboradores.eliminar', [$proyecto, $colaborador]) }}"
                                  onsubmit="return confirm('¿Quitar a {{ $colaborador->nombre_completo }} de este proyecto?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-bold text-margen hover:underline px-2 py-1">
                                    Quitar
                                </button>
                            </form>
                        @endif
                    </div>
                @empty
                    <p class="text-grafito/70 py-4">Sin colaboradores agregados.</p>
                @endforelse
            </div>

            @if ($esEncargado)
                <form method="POST" action="{{ route('proyectos.colaboradores.agregar', $proyecto) }}" class="mt-4 pt-4 border-t border-renglon space-y-2.5">
                    @csrf
                    <label for="usuario_id" class="block text-[15px] font-bold text-grafito">Agregar colaborador</label>
                    @if ($usuariosDisponibles->isNotEmpty())
                        <div class="flex gap-2">
                            <select id="usuario_id" name="usuario_id" required
                                    class="flex-1 min-w-0 rounded-lg border-[1.5px] border-tinta bg-white px-3 py-2 text-[15px] text-grafito">
                                <option value="">Selecciona un usuario...</option>
                                @foreach ($usuariosDisponibles as $candidato)
                                    <option value="{{ $candidato->id }}">{{ $candidato->nombre_completo }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn-secundario px-3.5 py-2 text-[15px] font-bold shrink-0">
                                Agregar
                            </button>
                        </div>
                    @else
                        <p class="text-[15px] text-grafito/70">Todos los usuarios ya participan.</p>
                    @endif
                </form>
            @endif
        </section>

        <section id="comentarios" class="lg:col-span-5 rounded-lg border-[1.5px] border-tinta bg-blanco p-5">
            <h2 class="font-mano text-[28px] text-tinta leading-none pb-3 border-b border-renglon mb-4">Comentarios</h2>

            <form method="POST" action="{{ route('proyectos.comentarios.guardar', $proyecto) }}" class="space-y-3 mb-5 pb-4 border-b border-renglon">
                @csrf
                <select name="tipo" required class="rounded-lg border-[1.5px] border-tinta bg-white px-3 py-1.5 text-[15px] font-semibold text-grafito">
                    <option value="nota" @selected(old('tipo') === 'nota')>Nota rápida</option>
                    <option value="aviso" @selected(old('tipo') === 'aviso')>Aviso general</option>
                </select>
                <textarea name="contenido" rows="2" required minlength="2" maxlength="1000"
                          placeholder="Escribe un comentario..."
                          class="w-full rounded-lg border-[1.5px] border-tinta bg-white px-3 py-2 text-[15px] text-grafito">{{ old('contenido') }}</textarea>
                @error('contenido') <p class="text-[15px] text-margen">{{ $message }}</p> @enderror
                <button type="submit" class="btn-principal px-4 py-2 text-[15px] font-bold">
                    Publicar
                </button>
            </form>

            <div class="divide-y divide-renglon max-h-80 overflow-y-auto">
                @forelse ($proyecto->comentarios as $comentario)
                    <div class="py-3 text-[15px]">
                        <div class="flex items-start justify-between gap-2 mb-1">
                            <span class="font-bold text-tinta">{{ $comentario->usuario->nombre_completo }} · {{ $comentario->etiquetaTipo() }}</span>
                            @if ((int) $comentario->usuario_id === (int) Auth::id() || $esEncargado)
                                <form method="POST" action="{{ route('proyectos.comentarios.eliminar', [$proyecto, $comentario]) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-bold text-margen">✕</button>
                                </form>
                            @endif
                        </div>
                        <p class="text-grafito whitespace-pre-line">{{ $comentario->contenido }}</p>
                        <p class="text-[15px] text-grafito/60 mt-1">{{ $comentario->created_at->diffForHumans() }}</p>
                    </div>
                @empty
                    <p class="text-[15px] text-grafito/70 py-4">Sin comentarios todavía.</p>
                @endforelse
            </div>
        </section>

        <section class="lg:col-span-3 rounded-lg border-[1.5px] border-tinta bg-blanco p-5">
            <div class="flex items-center justify-between pb-3 border-b border-renglon mb-4">
                <h2 class="font-mano text-[28px] text-tinta leading-none">Actividad</h2>
                <a href="{{ route('proyectos.historial', $proyecto) }}" class="text-[15px] font-bold text-tinta hover:underline">Ver todo →</a>
            </div>
            <div class="divide-y divide-renglon text-[15px]">
                @forelse ($historialesRecientes as $elemento)
                    <div class="py-2.5">
                        <p class="text-grafito">{{ $elemento->descripcion }}</p>
                        <p class="text-grafito/60 mt-0.5">{{ $elemento->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                @empty
                    <p class="text-grafito/70 py-4">Sin registros aún.</p>
                @endforelse
            </div>
        </section>
    </div>

    <div id="modalFinalizarTarea" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-grafito/60 p-4">
        <div class="w-full max-w-md rounded-lg bg-blanco p-6 border-[1.5px] border-tinta">
            <div class="flex items-start justify-between gap-3 mb-4">
                <div>
                    <h3 class="font-mano text-[28px] text-tinta leading-none">Finalizar tarea</h3>
                    <p id="nombreTareaFinalizar" class="text-[15px] text-grafito/75 mt-1"></p>
                </div>
                <button type="button" onclick="cerrarModalFinalizar()" class="font-bold text-margen">✕</button>
            </div>

            <form id="formularioFinalizarTarea" method="POST" action="" class="space-y-4">
                @csrf
                @method('PATCH')
                <input type="hidden" name="estado" value="finalizado">

                <div class="rounded-lg border-[1.5px] border-tinta bg-amarillo/45 p-3 text-[15px] text-grafito">
                    Horas estimadas: <strong id="horasEstimadasFinalizar">0</strong> h
                </div>

                <div>
                    <label for="modal_horas_reales" class="block text-[15px] font-bold text-grafito mb-1.5">
                        Horas reales invertidas *
                    </label>
                    <input id="modal_horas_reales" name="horas_reales" type="number" step="0.1" min="0.1" max="9999.99" required
                           placeholder="Ej. 4.5"
                           class="w-full rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2.5 text-[15px] text-grafito">
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-2">
                    <button type="button" onclick="cerrarModalFinalizar()"
                            class="rounded-lg border-[1.5px] border-grafito bg-white px-4 py-2 text-[15px] font-semibold text-grafito">
                        Cancelar
                    </button>
                    <button type="submit" class="btn-principal px-4 py-2 text-[15px] font-bold">
                        Confirmar
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function abrirModalFinalizar(urlAccion, nombreTarea, horasEstimadas) {
        const modal = document.getElementById('modalFinalizarTarea');
        document.getElementById('formularioFinalizarTarea').action = urlAccion;
        document.getElementById('nombreTareaFinalizar').textContent = nombreTarea;
        document.getElementById('horasEstimadasFinalizar').textContent = parseFloat(horasEstimadas).toFixed(1);
        const entrada = document.getElementById('modal_horas_reales');
        entrada.value = horasEstimadas;
        modal.classList.remove('hidden');
        entrada.focus();
    }

    function cerrarModalFinalizar() {
        document.getElementById('modalFinalizarTarea').classList.add('hidden');
    }
</script>
@endpush
