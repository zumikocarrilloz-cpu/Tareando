<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistorialProyecto extends Model
{
    use HasFactory;

    protected $table = 'historial_proyectos';

    public const ACCIONES = [
        'proyecto_creado' => 'Proyecto creado',
        'proyecto_actualizado' => 'Proyecto actualizado',
        'proyecto_estado' => 'Estado del proyecto',
        'colaborador_agregado' => 'Colaborador agregado',
        'colaborador_eliminado' => 'Colaborador eliminado',
        'tarea_creada' => 'Tarea creada',
        'tarea_actualizada' => 'Tarea actualizada',
        'tarea_asignada' => 'Tarea asignada',
        'tarea_estado' => 'Estado de tarea',
        'tarea_finalizada' => 'Tarea finalizada',
        'tarea_eliminada' => 'Tarea eliminada',
        'comentario_agregado' => 'Comentario publicado',
        'comentario_eliminado' => 'Comentario eliminado',
    ];

    protected $fillable = [
        'proyecto_id',
        'usuario_id',
        'accion',
        'descripcion',
        'datos_extra',
    ];

    protected function casts(): array
    {
        return [
            'datos_extra' => 'array',
        ];
    }

    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(Proyecto::class, 'proyecto_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function etiquetaAccion(): string
    {
        return self::ACCIONES[$this->accion] ?? ucfirst(str_replace('_', ' ', $this->accion));
    }
}
