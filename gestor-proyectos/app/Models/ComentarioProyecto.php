<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComentarioProyecto extends Model
{
    use HasFactory;

    protected $table = 'comentarios_proyectos';

    public const TIPOS = [
        'nota' => 'Nota rápida',
        'aviso' => 'Aviso general',
    ];

    protected $fillable = [
        'proyecto_id',
        'usuario_id',
        'tipo',
        'contenido',
    ];

    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(Proyecto::class, 'proyecto_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function etiquetaTipo(): string
    {
        return self::TIPOS[$this->tipo] ?? 'Nota rápida';
    }
}
