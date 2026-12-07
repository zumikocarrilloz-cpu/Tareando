<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tarea extends Model
{
    use HasFactory;

    protected $table = 'tareas';

    public const ESTADO_AGENDADO = 'agendado';
    public const ESTADO_EN_PROCESO = 'en_proceso';
    public const ESTADO_EN_REVISION = 'en_revision';
    public const ESTADO_FINALIZADO = 'finalizado';

    public const ESTADOS = [
        self::ESTADO_AGENDADO => 'Agendado',
        self::ESTADO_EN_PROCESO => 'En proceso',
        self::ESTADO_EN_REVISION => 'En revisión',
        self::ESTADO_FINALIZADO => 'Finalizado',
    ];

    public const ORDEN_ESTADOS = [
        self::ESTADO_AGENDADO,
        self::ESTADO_EN_PROCESO,
        self::ESTADO_EN_REVISION,
        self::ESTADO_FINALIZADO,
    ];

    protected $fillable = [
        'proyecto_id',
        'asignado_a',
        'creado_por',
        'nombre',
        'descripcion',
        'estado',
        'horas_estimadas',
        'horas_reales',
        'finalizada_en',
    ];

    protected function casts(): array
    {
        return [
            'horas_estimadas' => 'float',
            'horas_reales' => 'float',
            'finalizada_en' => 'datetime',
        ];
    }

    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(Proyecto::class, 'proyecto_id');
    }

    public function asignado(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'asignado_a');
    }

    public function creador(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'creado_por');
    }

    public function etiquetaEstado(): string
    {
        return self::ESTADOS[$this->estado] ?? ucfirst($this->estado);
    }

    public function estaFinalizada(): bool
    {
        return $this->estado === self::ESTADO_FINALIZADO;
    }

    public function diferenciaHoras(): ?float
    {
        if ($this->horas_reales === null) {
            return null;
        }

        return round($this->horas_reales - $this->horas_estimadas, 2);
    }
}
