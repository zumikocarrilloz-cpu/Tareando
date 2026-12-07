@extends('plantillas.principal')

@section('titulo', $usuario->nombre_completo)

@section('contenido')
    <div class="max-w-4xl mx-auto">
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <a href="{{ route('usuarios.indice') }}" class="text-[15px] font-bold text-tinta hover:underline">← Volver a usuarios</a>
            <div class="flex items-center gap-2.5">
                <a href="{{ route('usuarios.editar', $usuario) }}" class="btn-principal px-4 py-2 text-[15px] font-bold">
                    Editar usuario
                </a>
                @if (Auth::id() !== $usuario->id)
                    <form method="POST" action="{{ route('usuarios.eliminar', $usuario) }}"
                          onsubmit="return confirm('¿Seguro que deseas eliminar a {{ $usuario->nombre_completo }}?');">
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

        <div class="rounded-lg border-[1.5px] border-tinta bg-blanco p-6 sm:p-8 mb-6">
            <div class="pb-5 border-b border-renglon">
                <h1 class="font-mano text-[38px] text-tinta leading-none">{{ $usuario->nombre }} {{ $usuario->apellido }}</h1>
                <p class="text-[15px] font-semibold text-grafito/75 mt-1">{{ '@' . $usuario->nombre_usuario }}</p>
            </div>

            <dl class="grid sm:grid-cols-3 gap-6 pt-5 text-[15px]">
                <div>
                    <dt class="text-grafito/70">Nombre y Apellido</dt>
                    <dd class="font-bold text-grafito">{{ $usuario->nombre }} {{ $usuario->apellido }}</dd>
                </div>
                <div>
                    <dt class="text-grafito/70">Correo</dt>
                    <dd class="font-bold text-grafito break-all">{{ $usuario->correo }}</dd>
                </div>
                <div>
                    <dt class="text-grafito/70">Teléfono</dt>
                    <dd class="font-bold text-grafito">{{ $usuario->telefono }}</dd>
                </div>
            </dl>

            <div class="grid grid-cols-3 gap-4 mt-6 pt-5 border-t border-renglon text-center text-[15px]">
                <div class="rounded-lg border border-renglon bg-papel p-3">
                    <p class="text-2xl font-bold text-tinta">{{ $usuario->proyectos_encargados_count }}</p>
                    <p class="text-grafito/75">Como encargado</p>
                </div>
                <div class="rounded-lg border border-renglon bg-papel p-3">
                    <p class="text-2xl font-bold text-tinta">{{ $usuario->proyectos_colaborando_count }}</p>
                    <p class="text-grafito/75">Como colaborador</p>
                </div>
                <div class="rounded-lg border border-renglon bg-papel p-3">
                    <p class="text-2xl font-bold text-tinta">{{ $usuario->tareas_asignadas_count }}</p>
                    <p class="text-grafito/75">Tareas asignadas</p>
                </div>
            </div>
        </div>

        <div class="rounded-lg border-[1.5px] border-tinta bg-blanco p-6">
            <h2 class="font-mano text-[28px] text-tinta leading-none pb-3 border-b border-renglon mb-4">Proyectos compartidos</h2>
            <div class="divide-y divide-renglon">
                @forelse ($proyectosCompartidos as $proyecto)
                    <a href="{{ route('proyectos.mostrar', $proyecto) }}"
                       class="flex items-center justify-between gap-4 py-3.5 hover:bg-papel px-2 rounded-lg transition">
                        <div>
                            <p class="text-[15px] font-bold text-tinta">{{ $proyecto->nombre }}</p>
                            <p class="text-[15px] text-grafito/75">
                                {{ (int) $proyecto->encargado_id === (int) $usuario->id ? 'Encargado' : 'Colaborador' }} · {{ $proyecto->tareas_count }} tarea(s)
                            </p>
                        </div>
                        @include('parciales.insignia-estado', ['estado' => $proyecto->estado, 'tipo' => 'proyecto'])
                    </a>
                @empty
                    <p class="text-[15px] text-grafito/75 py-4 text-center">No comparten proyectos visibles.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
