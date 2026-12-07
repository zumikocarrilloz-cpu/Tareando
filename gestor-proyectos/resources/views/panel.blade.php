@extends('plantillas.principal')

@section('titulo', 'Inicio')

@section('contenido')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="font-mano text-[38px] sm:text-[44px] text-tinta leading-none">
                <span class="bg-amarillo/75 px-2 rounded">Hola, {{ Auth::user()->nombre }}</span>
            </h1>
            <p class="text-[15px] text-grafito/80 mt-2">Resumen de tus proyectos, tareas y actividad.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('proyectos.crear') }}" class="btn-principal px-4 py-2 text-[15px] font-bold">
                + Nuevo proyecto
            </a>
            <a href="{{ route('proyectos.indice') }}" class="btn-secundario px-4 py-2 text-[15px] font-bold">
                Ver proyectos
            </a>
        </div>
    </div>

    {{-- 4 métricas en una fila simple sobre papel liso --}}
    <div class="rounded-lg border-[1.5px] border-tinta bg-blanco p-6 mb-10 grid grid-cols-2 lg:grid-cols-4 gap-6">
        <div>
            <p class="text-3xl font-bold text-tinta">{{ $estadisticas['total_proyectos'] }}</p>
            <p class="text-[15px] font-semibold text-grafito mt-1">Proyectos</p>
        </div>
        <div>
            <p class="text-3xl font-bold text-tinta">{{ $estadisticas['tareas_pendientes'] }}</p>
            <p class="text-[15px] font-semibold text-grafito mt-1">Tareas activas</p>
        </div>
        <div>
            <p class="text-3xl font-bold text-grafito">{{ number_format($estadisticas['horas_estimadas'], 1) }} h</p>
            <p class="text-[15px] font-semibold text-grafito mt-1">Horas estimadas</p>
        </div>
        <div>
            <p class="text-3xl font-bold text-emerald-700">{{ number_format($estadisticas['horas_reales'], 1) }} h</p>
            <p class="text-[15px] font-semibold text-grafito mt-1">Horas reales</p>
        </div>
    </div>

    <div class="grid lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-7 space-y-8">
            <section class="rounded-lg border-[1.5px] border-tinta bg-blanco p-6">
                <div class="flex items-center justify-between pb-3 border-b border-renglon mb-4">
                    <h2 class="font-mano text-[28px] text-tinta leading-none">Proyectos recientes</h2>
                    <a href="{{ route('proyectos.indice') }}" class="text-[15px] font-bold text-tinta hover:underline">Ver todos →</a>
                </div>

                <div class="divide-y divide-renglon">
                    @forelse ($proyectos->take(5) as $proyecto)
                        @php
                            $porcentaje = $proyecto->tareas_count > 0 ? round(($proyecto->tareas_completadas_count / $proyecto->tareas_count) * 100) : 0;
                        @endphp
                        <a href="{{ route('proyectos.mostrar', $proyecto) }}" class="block py-4 hover:bg-papel px-2 rounded-lg transition">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <h3 class="text-[16px] font-bold text-tinta">{{ $proyecto->nombre }}</h3>
                                    <p class="text-[15px] text-grafito/75 line-clamp-1 mt-0.5">{{ $proyecto->descripcion }}</p>
                                </div>
                                @include('parciales.insignia-estado', ['estado' => $proyecto->estado, 'tipo' => 'proyecto'])
                            </div>
                            <div class="mt-3 flex items-center gap-3">
                                <div class="flex-1 h-2 rounded-lg bg-stone-200 overflow-hidden">
                                    <div class="h-full bg-tinta" style="width: {{ $porcentaje }}%"></div>
                                </div>
                                <span class="text-[15px] font-semibold text-grafito">{{ $porcentaje }}%</span>
                            </div>
                        </a>
                    @empty
                        <div class="py-8 text-center">
                            <p class="text-[15px] text-grafito/80">Aún no participas en ningún proyecto.</p>
                            <a href="{{ route('proyectos.crear') }}" class="mt-3 inline-flex btn-principal px-4 py-2 text-[15px] font-bold">
                                + Crear proyecto
                            </a>
                        </div>
                    @endforelse
                </div>
            </section>

            <section class="rounded-lg border-[1.5px] border-tinta bg-blanco p-6">
                <h2 class="font-mano text-[28px] text-tinta leading-none pb-3 border-b border-renglon mb-4">Mis tareas asignadas</h2>
                <div class="divide-y divide-renglon">
                    @forelse ($misTareas as $tarea)
                        <a href="{{ route('proyectos.tareas.mostrar', [$tarea->proyecto, $tarea]) }}"
                           class="flex items-start justify-between gap-3 py-3.5 hover:bg-papel px-2 rounded-lg transition">
                            <div class="min-w-0">
                                <p class="text-[15px] font-bold text-grafito">{{ $tarea->nombre }}</p>
                                <p class="text-[15px] text-grafito/70">{{ $tarea->proyecto->nombre }} · {{ number_format($tarea->horas_estimadas, 1) }} h</p>
                            </div>
                            @include('parciales.insignia-estado', ['estado' => $tarea->estado, 'tipo' => 'tarea'])
                        </a>
                    @empty
                        <p class="text-[15px] text-grafito/75 py-6 text-center">No tienes tareas asignadas por ahora.</p>
                    @endforelse
                </div>
            </section>
        </div>

        <aside class="lg:col-span-5 rounded-lg border-[1.5px] border-tinta bg-blanco p-6">
            <h2 class="font-mano text-[28px] text-tinta leading-none pb-3 border-b border-renglon mb-4">Actividad reciente</h2>
            <div class="divide-y divide-renglon">
                @forelse ($historialesRecientes as $elemento)
                    <div class="py-3 text-[15px]">
                        <p class="text-grafito">{{ $elemento->descripcion }}</p>
                        <p class="text-[15px] text-grafito/65 mt-0.5">
                            {{ $elemento->proyecto->nombre }} · {{ $elemento->created_at->diffForHumans() }}
                        </p>
                    </div>
                @empty
                    <p class="text-[15px] text-grafito/75 py-6 text-center">Sin movimientos recientes.</p>
                @endforelse
            </div>
        </aside>
    </div>
@endsection
