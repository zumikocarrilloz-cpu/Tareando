@extends('plantillas.principal')

@section('titulo', 'Proyectos')

@section('contenido')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="font-mano text-[38px] sm:text-[44px] text-tinta leading-none">Proyectos</h1>
            <p class="text-[15px] text-grafito/80 mt-1.5">Proyectos donde participas como encargado o colaborador.</p>
        </div>
        <a href="{{ route('proyectos.crear') }}" class="btn-principal px-4 py-2.5 text-[15px] font-bold text-center">
            + Nuevo proyecto
        </a>
    </div>

    <form method="GET" action="{{ route('proyectos.indice') }}"
          class="mb-8 rounded-lg border-[1.5px] border-tinta bg-blanco p-4 flex flex-col sm:flex-row gap-3">
        <input type="text" name="buscar" value="{{ $busqueda }}"
               placeholder="Buscar por nombre o descripción..."
               class="flex-1 rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2 text-[15px] text-grafito focus:outline-none focus:ring-2 focus:ring-amarillo">
        <select name="estado"
                class="rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2 text-[15px] text-grafito focus:outline-none focus:ring-2 focus:ring-amarillo">
            <option value="">Todos los status</option>
            @foreach (\App\Models\Proyecto::ESTADOS as $clave => $etiqueta)
                <option value="{{ $clave }}" @selected($estado === $clave)>{{ $etiqueta }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-secundario px-5 py-2 text-[15px] font-bold">
            Filtrar
        </button>
        @if ($busqueda !== '' || $estado !== '')
            <a href="{{ route('proyectos.indice') }}"
               class="rounded-lg border-[1.5px] border-grafito bg-white px-4 py-2 text-[15px] font-semibold text-grafito text-center">
                Limpiar
            </a>
        @endif
    </form>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($proyectos as $proyecto)
            @php
                $esEncargado = $proyecto->esEncargado(Auth::user());
                $porcentaje = $proyecto->tareas_count > 0 ? round(($proyecto->tareas_completadas_count / $proyecto->tareas_count) * 100) : 0;
            @endphp
            <div class="flex flex-col justify-between rounded-lg border-[1.5px] border-tinta bg-blanco p-5">
                <div>
                    <div class="flex items-start justify-between gap-2 mb-3">
                        <span class="text-[15px] font-semibold text-tinta">
                            {{ $esEncargado ? 'Encargado' : 'Colaborador' }}
                        </span>
                        @include('parciales.insignia-estado', ['estado' => $proyecto->estado, 'tipo' => 'proyecto'])
                    </div>

                    <a href="{{ route('proyectos.mostrar', $proyecto) }}" class="block group">
                        <h2 class="font-mano text-[28px] text-tinta group-hover:underline leading-tight">{{ $proyecto->nombre }}</h2>
                        <p class="mt-1.5 text-[15px] text-grafito/80 line-clamp-2">{{ $proyecto->descripcion }}</p>
                    </a>
                </div>

                <div class="mt-5 pt-4 border-t border-renglon space-y-3">
                    <div>
                        <div class="flex items-center justify-between text-[15px] text-grafito mb-1">
                            <span>{{ $proyecto->tareas_completadas_count }}/{{ $proyecto->tareas_count }} tareas</span>
                            <span class="font-bold">{{ $porcentaje }}%</span>
                        </div>
                        <div class="h-2 w-full rounded-lg bg-stone-200 overflow-hidden">
                            <div class="h-full bg-tinta" style="width: {{ $porcentaje }}%"></div>
                        </div>
                    </div>

                    <div class="text-[15px] text-grafito/80">
                        <p>Encargado: <strong class="text-grafito">{{ $proyecto->encargado->nombre_completo }}</strong></p>
                        <p>Horas: <strong class="text-grafito">{{ number_format($proyecto->suma_horas_estimadas ?? 0, 1) }} h / {{ number_format($proyecto->suma_horas_reales ?? 0, 1) }} h</strong></p>
                    </div>

                    <div class="pt-1">
                        <a href="{{ route('proyectos.mostrar', $proyecto) }}" class="text-[15px] font-bold text-tinta hover:underline">
                            Abrir proyecto →
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="md:col-span-2 lg:col-span-3 rounded-lg border-[1.5px] border-dashed border-tinta bg-blanco p-10 text-center">
                <p class="text-[15px] font-bold text-grafito">No hay proyectos para mostrar.</p>
                <a href="{{ route('proyectos.crear') }}" class="mt-4 inline-flex btn-principal px-4 py-2 text-[15px] font-bold">
                    + Nuevo proyecto
                </a>
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $proyectos->links() }}
    </div>
@endsection
