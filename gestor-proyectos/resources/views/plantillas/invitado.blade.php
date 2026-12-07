<!DOCTYPE html>
<html lang="es" class="h-full bg-papel">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Acceso') · Tareando</title>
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
    </style>
</head>
<body class="min-h-screen bg-papel text-grafito antialiased">
    <div class="min-h-screen grid lg:grid-cols-2">
        <div class="bg-tinta p-8 sm:p-12 lg:p-16 text-white flex flex-col justify-between border-b-[1.5px] lg:border-b-0 lg:border-r-[1.5px] border-tinta">
            <div class="max-w-md">
                <p class="font-mano text-4xl text-amarillo mb-6">Tareando</p>
                <h1 class="font-mano text-4xl sm:text-5xl leading-tight mb-4">
                    Manejador de proyectos, tareas y colaboradores.
                </h1>
                <p class="text-[15px] text-white/90 leading-relaxed">
                    Organiza proyectos, asigna tareas y compara horas estimadas contra horas reales.
                </p>
            </div>
        </div>

        <div class="flex flex-col justify-center px-6 py-12 sm:px-12 lg:px-16 bg-blanco">
            <div class="w-full max-w-md">
                @if (session('exito'))
                    <div class="mb-6 rounded-lg border-[1.5px] border-tinta bg-papel px-4 py-3 text-[15px] font-semibold text-grafito">
                        {{ session('exito') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-lg border-[1.5px] border-margen bg-papel px-4 py-3 text-[15px] text-grafito">
                        <p class="font-bold text-margen mb-1">Revisa los campos:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('contenido')
            </div>
        </div>
    </div>
</body>
</html>
