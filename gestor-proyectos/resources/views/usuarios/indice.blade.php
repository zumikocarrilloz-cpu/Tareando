@extends('plantillas.principal')

@section('titulo', 'Usuarios')

@section('contenido')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="font-mano text-[38px] sm:text-[44px] text-tinta leading-none">Usuarios</h1>
            <p class="text-[15px] text-grafito/80 mt-1.5">Miembros del equipo y su información de contacto.</p>
        </div>
        <a href="{{ route('usuarios.crear') }}" class="btn-principal px-4 py-2.5 text-[15px] font-bold text-center">
            + Nuevo usuario
        </a>
    </div>

    <form method="GET" action="{{ route('usuarios.indice') }}"
          class="mb-6 rounded-lg border-[1.5px] border-tinta bg-blanco p-4 flex flex-col sm:flex-row gap-3">
        <input type="text" name="buscar" value="{{ $busqueda }}"
               placeholder="Buscar por nombre, apellido, usuario, correo o teléfono..."
               class="flex-1 rounded-lg border-[1.5px] border-tinta bg-white px-3.5 py-2 text-[15px] text-grafito focus:outline-none focus:ring-2 focus:ring-amarillo">
        <button type="submit" class="btn-secundario px-5 py-2 text-[15px] font-bold">
            Buscar
        </button>
        @if ($busqueda !== '')
            <a href="{{ route('usuarios.indice') }}"
               class="rounded-lg border-[1.5px] border-grafito bg-white px-4 py-2 text-[15px] font-semibold text-grafito text-center">
                Limpiar
            </a>
        @endif
    </form>

    <div class="rounded-lg border-[1.5px] border-tinta bg-blanco overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-renglon text-[15px]">
                <thead class="bg-papel border-b-[1.5px] border-tinta text-left font-bold text-tinta">
                    <tr>
                        <th class="px-5 py-3.5">Nombre</th>
                        <th class="px-5 py-3.5">Nombre de usuario</th>
                        <th class="px-5 py-3.5">Correo</th>
                        <th class="px-5 py-3.5">Teléfono</th>
                        <th class="px-5 py-3.5 text-center">Proyectos</th>
                        <th class="px-5 py-3.5 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-renglon">
                    @forelse ($usuarios as $usuario)
                        <tr class="hover:bg-papel/60 transition">
                            <td class="px-5 py-3.5">
                                <a href="{{ route('usuarios.mostrar', $usuario) }}" class="font-bold text-tinta hover:underline">
                                    {{ $usuario->nombre }} {{ $usuario->apellido }}
                                </a>
                            </td>
                            <td class="px-5 py-3.5 text-grafito">{{ '@' . $usuario->nombre_usuario }}</td>
                            <td class="px-5 py-3.5 text-grafito">{{ $usuario->correo }}</td>
                            <td class="px-5 py-3.5 text-grafito">{{ $usuario->telefono }}</td>
                            <td class="px-5 py-3.5 text-center text-grafito/80">
                                {{ $usuario->proyectos_encargados_count }} enc. · {{ $usuario->proyectos_colaborando_count }} col.
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('usuarios.mostrar', $usuario) }}"
                                       class="rounded-lg border-[1.5px] border-tinta bg-white px-2.5 py-1 text-[15px] font-semibold text-tinta hover:bg-amarillo/50">
                                        Ver
                                    </a>
                                    <a href="{{ route('usuarios.editar', $usuario) }}"
                                       class="rounded-lg border-[1.5px] border-tinta bg-papel px-2.5 py-1 text-[15px] font-semibold text-tinta hover:bg-amarillo/50">
                                        Editar
                                    </a>
                                    @if (Auth::id() !== $usuario->id)
                                        <form method="POST" action="{{ route('usuarios.eliminar', $usuario) }}"
                                              onsubmit="return confirm('¿Seguro que deseas eliminar a {{ $usuario->nombre_completo }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="rounded-lg border-[1.5px] border-margen bg-white px-2.5 py-1 text-[15px] font-semibold text-margen hover:bg-margen hover:text-white transition">
                                                Eliminar
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-[15px] text-grafito/75">
                                No se encontraron usuarios.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">
        {{ $usuarios->links() }}
    </div>
@endsection
