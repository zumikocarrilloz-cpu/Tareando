@extends('plantillas.principal')

@section('titulo', 'Historial · ' . $proyecto->nombre)

@section('contenido')
    <div class="max-w-4xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('proyectos.mostrar', $proyecto) }}" class="text-[15px] font-bold text-tinta hover:underline">
                ← Volver a {{ $proyecto->nombre }}
            </a>
            <h1 class="mt-2 font-mano text-[38px] text-tinta leading-none">Historial del proyecto</h1>
        </div>

        <form method="GET" action="{{ route('proyectos.historial', $proyecto) }}"
              class="mb-6 rounded-lg border-[1.5px] border-tinta bg-blanco p-4 flex flex-col sm:flex-row gap-3">
            <select name="usuario_id"
                    class="flex-1 rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2 text-[15px] text-grafito">
                <option value="">Todos los usuarios</option>
                @foreach ($miembros as $miembro)
                    <option value="{{ $miembro->id }}" @selected((string) $filtroMiembro === (string) $miembro->id)>
                        {{ $miembro->nombre_completo }} ({{ '@' . $miembro->nombre_usuario }})
                    </option>
                @endforeach
            </select>

            <select name="accion"
                    class="flex-1 rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2 text-[15px] text-grafito">
                <option value="">Todas las acciones</option>
                @foreach (\App\Models\HistorialProyecto::ACCIONES as $clave => $etiqueta)
                    <option value="{{ $clave }}" @selected($filtroAccion === $clave)>{{ $etiqueta }}</option>
                @endforeach
            </select>

            <button type="submit" class="btn-secundario px-5 py-2 text-[15px] font-bold">
                Filtrar
            </button>
            @if ($filtroMiembro || $filtroAccion !== '')
                <a href="{{ route('proyectos.historial', $proyecto) }}"
                   class="rounded-lg border-[1.5px] border-grafito bg-white px-4 py-2 text-[15px] font-semibold text-grafito text-center">
                    Limpiar
                </a>
            @endif
        </form>

        <div class="rounded-lg border-[1.5px] border-tinta bg-blanco p-6 divide-y divide-renglon">
            @forelse ($historiales as $registro)
                <div class="py-4 text-[15px]">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                        <span class="font-bold text-tinta">{{ $registro->usuario?->nombre_completo ?? 'Sistema' }} · {{ $registro->etiquetaAccion() }}</span>
                        <span class="text-[15px] text-grafito/70">{{ $registro->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <p class="text-grafito">{{ $registro->descripcion }}</p>
                </div>
            @empty
                <p class="text-[15px] text-grafito/75 text-center py-6">No hay eventos registrados.</p>
            @endforelse
        </div>

        <div class="mt-5">
            {{ $historiales->links() }}
        </div>
    </div>
@endsection
