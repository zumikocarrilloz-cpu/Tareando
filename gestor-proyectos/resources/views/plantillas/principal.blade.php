<!DOCTYPE html>
<html lang="es" class="h-full bg-papel">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Inicio') · Tareando</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&family=Patrick+Hand&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Nunito"', 'system-ui', 'sans-serif'],
                        mano: ['"Patrick Hand"', 'cursive'],
                    },
                    colors: {
                        papel: '#FBF7EA',
                        blanco: '#FFFDF7',
                        renglon: '#BFD7EA',
                        margen: '#E0524D',
                        tinta: '#1F3A8A',
                        grafito: '#2B2B2B',
                        amarillo: '#FFE066',
                    },
                },
            },
        };
    </script>
    <style>
        body {
            font-family: 'Nunito', system-ui, sans-serif;
            font-size: 15px;
            color: #2B2B2B;
            background-color: #FBF7EA;
        }

        .hoja-suave {
            background-color: #FBF7EA;
            background-image: repeating-linear-gradient(
                to bottom,
                transparent 0px,
                transparent 31px,
                rgba(191, 215, 234, 0.38) 31px,
                rgba(191, 215, 234, 0.38) 32px
            );
        }

        .btn-principal {
            background-color: #1F3A8A;
            color: #FFFFFF;
            border: 1.5px solid #1F3A8A;
            border-radius: 8px;
            box-shadow: 2px 2px 0 #1F3A8A;
            transition: transform 0.08s ease, box-shadow 0.08s ease;
        }

        .btn-principal:hover {
            background-color: #172B69;
        }

        .btn-principal:active {
            transform: translate(1px, 1px);
            box-shadow: 1px 1px 0 #1F3A8A;
        }

        .btn-secundario {
            background-color: #FFFDF7;
            color: #1F3A8A;
            border: 1.5px solid #1F3A8A;
            border-radius: 8px;
            box-shadow: 2px 2px 0 #1F3A8A;
            transition: transform 0.08s ease, box-shadow 0.08s ease;
        }

        .btn-secundario:hover {
            background-color: #FFE066;
            color: #2B2B2B;
        }

        .btn-secundario:active {
            transform: translate(1px, 1px);
            box-shadow: 1px 1px 0 #1F3A8A;
        }
    </style>
</head>

<body class="min-h-full bg-papel text-grafito antialiased">
    <div class="min-h-screen hoja-suave relative flex flex-col">
        {{-- Margen rojo a la izquierda --}}
        <div class="hidden md:block fixed inset-y-0 left-10 w-[1.5px] bg-margen/75 z-20 pointer-events-none"></div>

        {{-- Barra superior simple --}}
        <header class="sticky top-0 z-30 bg-blanco border-b-[1.5px] border-tinta md:pl-12">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 items-center justify-between gap-4">
                    <div class="flex items-center gap-8">
                        <a href="{{ route('panel') }}" class="flex items-center gap-2.5">
                            <span class="font-mano text-[30px] leading-none text-tinta">Tareando</span>
                        </a>

                        <nav class="hidden md:flex items-center gap-6">
                            <a href="{{ route('panel') }}"
                               class="py-1 text-[15px] font-bold transition {{ request()->routeIs('panel') ? 'text-tinta border-b-4 border-amarillo' : 'text-grafito/75 hover:text-tinta' }}">
                                Inicio
                            </a>
                            <a href="{{ route('proyectos.indice') }}"
                               class="py-1 text-[15px] font-bold transition {{ request()->routeIs('proyectos.*') ? 'text-tinta border-b-4 border-amarillo' : 'text-grafito/75 hover:text-tinta' }}">
                                Proyectos
                            </a>
                            <a href="{{ route('usuarios.indice') }}"
                               class="py-1 text-[15px] font-bold transition {{ request()->routeIs('usuarios.*') ? 'text-tinta border-b-4 border-amarillo' : 'text-grafito/75 hover:text-tinta' }}">
                                Usuarios
                            </a>
                        </nav>
                    </div>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('usuarios.mostrar', Auth::user()) }}"
                           class="hidden sm:inline-flex items-center gap-2 text-[15px] font-semibold text-grafito hover:text-tinta">
                            <span>{{ Auth::user()->nombre_completo }}</span>
                        </a>

                        <form method="POST" action="{{ route('salir') }}">
                            @csrf
                            <button type="submit"
                                    class="rounded-lg border-[1.5px] border-margen bg-blanco px-3 py-1.5 text-[15px] font-semibold text-margen hover:bg-margen hover:text-white transition">
                                Salir
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Navegación en celular --}}
                <nav class="flex md:hidden items-center gap-5 pb-2.5 overflow-x-auto">
                    <a href="{{ route('panel') }}"
                       class="py-0.5 text-[15px] font-bold {{ request()->routeIs('panel') ? 'text-tinta border-b-4 border-amarillo' : 'text-grafito/75' }}">
                        Inicio
                    </a>
                    <a href="{{ route('proyectos.indice') }}"
                       class="py-0.5 text-[15px] font-bold {{ request()->routeIs('proyectos.*') ? 'text-tinta border-b-4 border-amarillo' : 'text-grafito/75' }}">
                        Proyectos
                    </a>
                    <a href="{{ route('usuarios.indice') }}"
                       class="py-0.5 text-[15px] font-bold {{ request()->routeIs('usuarios.*') ? 'text-tinta border-b-4 border-amarillo' : 'text-grafito/75' }}">
                        Usuarios
                    </a>
                </nav>
            </div>
        </header>

        <main class="flex-1 md:pl-12 py-8">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                @if (session('exito'))
                    <div class="mb-6 flex items-center justify-between gap-3 rounded-lg border-[1.5px] border-tinta bg-blanco px-4 py-3 text-[15px] text-grafito">
                        <span class="font-semibold">{{ session('exito') }}</span>
                        <button type="button" onclick="this.parentElement.remove()" class="font-bold text-tinta">✕</button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 flex items-center justify-between gap-3 rounded-lg border-[1.5px] border-margen bg-blanco px-4 py-3 text-[15px] text-margen">
                        <span class="font-semibold">{{ session('error') }}</span>
                        <button type="button" onclick="this.parentElement.remove()" class="font-bold">✕</button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-lg border-[1.5px] border-margen bg-blanco px-4 py-3 text-[15px] text-grafito">
                        <p class="font-bold text-margen mb-1">Revisa los siguientes errores:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('contenido')
            </div>
        </main>
    </div>
    @stack('scripts')
</body>

</html>
