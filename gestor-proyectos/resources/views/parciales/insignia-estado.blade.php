@php
    $tipo = $tipo ?? 'proyecto';
    $estilos = $tipo === 'tarea'
        ? [
            'agendado' => 'bg-stone-100 text-grafito border-stone-300',
            'en_proceso' => 'bg-sky-100 text-tinta border-sky-300',
            'en_revision' => 'bg-amarillo/70 text-grafito border-amber-400',
            'finalizado' => 'bg-emerald-100 text-emerald-900 border-emerald-400',
        ]
        : [
            'agendado' => 'bg-stone-100 text-grafito border-stone-300',
            'en_proceso' => 'bg-sky-100 text-tinta border-sky-300',
            'finalizado' => 'bg-emerald-100 text-emerald-900 border-emerald-400',
        ];
    $etiquetas = $tipo === 'tarea' ? \App\Models\Tarea::ESTADOS : \App\Models\Proyecto::ESTADOS;
    $claseInsignia = $estilos[$estado] ?? 'bg-stone-100 text-grafito border-stone-300';
    $etiqueta = $etiquetas[$estado] ?? ucfirst($estado);
@endphp
<span class="inline-flex items-center rounded-lg border px-2.5 py-0.5 text-[15px] font-semibold {{ $claseInsignia }}">
    {{ $etiqueta }}
</span>
