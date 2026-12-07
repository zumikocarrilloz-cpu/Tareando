@extends('plantillas.principal')

@section('titulo', $tarea->nombre . ' · ' . $proyecto->nombre)

@section('contenido')
    @php
        $esEncargado = $proyecto->esEncargado(Auth::user());
        $diferencia = $tarea->diferenciaHoras();
    @endphp

    <div class="max-w-3xl mx-auto">
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <a href="{{ route('proyectos.mostrar', $proyecto) }}" class="text-[15px] font-bold text-tinta hover:underline">
                ← Volver a {{ $proyecto->nombre }}
            </a>
            <div class="flex items-center gap-2.5">
                @if (!$tarea->estaFinalizada() || $esEncargado)
                    <a href="{{ route('proyectos.tareas.editar', [$proyecto, $tarea]) }}" class="btn-principal px-4 py-2 text-[15px] font-bold">
                        Editar tarea
                    </a>
                @endif
                @if ($esEncargado || ((int) $tarea->creado_por === (int) Auth::id() && !$tarea->estaFinalizada()))
                    <form method="POST" action="{{ route('proyectos.tareas.eliminar', [$proyecto, $tarea]) }}"
                          onsubmit="return confirm('¿Seguro que deseas eliminar esta tarea?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="rounded-lg border-[1.5px] border-margen bg-white px-4 py-2 text-[15px] font-bold text-margen hover:bg-margen hover:text-white transition">
                            Eliminar
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <div class="rounded-lg border-[1.5px] border-tinta bg-blanco p-6 sm:p-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2.5 flex-wrap mb-2">
                        @include('parciales.insignia-estado', ['estado' => $tarea->estado, 'tipo' => 'tarea'])
                        <span class="text-[15px] text-grafito/75">Proyecto: {{ $proyecto->nombre }}</span>
                    </div>
                    <h1 class="font-mano text-[38px] text-tinta leading-none">{{ $tarea->nombre }}</h1>
                </div>

                @if (!$tarea->estaFinalizada() && (int) $tarea->asignado_a !== (int) Auth::id())
                    <form method="POST" action="{{ route('proyectos.tareas.autoasignar', [$proyecto, $tarea]) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn-secundario px-3.5 py-2 text-[15px] font-bold">
                            Asignarme
                        </button>
                    </form>
                @endif
            </div>

            <p class="text-[15px] text-grafito leading-relaxed">{{ $tarea->descripcion }}</p>

            <dl class="grid sm:grid-cols-2 gap-4 pt-4 border-t border-renglon text-[15px]">
                <div>
                    <dt class="text-grafito/70">Encargado</dt>
                    <dd class="font-bold text-grafito">{{ $tarea->asignado?->nombre_completo ?? 'Sin asignar' }}</dd>
                </div>
                <div>
                    <dt class="text-grafito/70">Creada por</dt>
                    <dd class="font-bold text-grafito">{{ $tarea->creador?->nombre_completo ?? 'Sistema' }} · {{ $tarea->created_at->format('d/m/Y H:i') }}</dd>
                </div>
            </dl>

            <div class="pt-4 border-t border-renglon grid sm:grid-cols-3 gap-4 text-center">
                <div class="rounded-lg border border-renglon bg-papel p-4">
                    <p class="text-[15px] text-grafito/75">Horas estimadas</p>
                    <p class="mt-1 text-2xl font-bold text-grafito">{{ number_format($tarea->horas_estimadas, 1) }} h</p>
                </div>
                <div class="rounded-lg border border-renglon bg-papel p-4">
                    <p class="text-[15px] text-grafito/75">Horas reales</p>
                    <p class="mt-1 text-2xl font-bold {{ $tarea->horas_reales !== null ? 'text-emerald-700' : 'text-grafito/40' }}">
                        {{ $tarea->horas_reales !== null ? number_format($tarea->horas_reales, 1) . ' h' : 'Pendiente' }}
                    </p>
                </div>
                <div class="rounded-lg border border-renglon bg-papel p-4">
                    <p class="text-[15px] text-grafito/75">Diferencia</p>
                    @if ($diferencia !== null)
                        <p class="mt-1 text-2xl font-bold {{ $diferencia > 0 ? 'text-margen' : 'text-emerald-700' }}">
                            {{ $diferencia > 0 ? '+' . number_format($diferencia, 1) : number_format($diferencia, 1) }} h
                        </p>
                    @else
                        <p class="mt-1 text-2xl font-bold text-grafito/40">—</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
