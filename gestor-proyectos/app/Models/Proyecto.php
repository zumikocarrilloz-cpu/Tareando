<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Proyecto extends Model
{
    use HasFactory;

    protected $table = 'proyectos';

    public const ESTADO_AGENDADO = 'agendado';
    public const ESTADO_EN_PROCESO = 'en_proceso';
    public const ESTADO_FINALIZADO = 'finalizado';

    public const ESTADOS = [
        self::ESTADO_AGENDADO => 'Agendado',
        self::ESTADO_EN_PROCESO => 'En proceso',
        self::ESTADO_FINALIZADO => 'Finalizado',
    ];

    protected $fillable = [
        'nombre',
        'descripcion',
        'estado',
        'encargado_id',
    ];

    public function encargado(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'encargado_id');
    }

    public function colaboradores(): BelongsToMany
    {
        return $this->belongsToMany(Usuario::class, 'proyecto_usuario', 'proyecto_id', 'usuario_id')
            ->withTimestamps();
    }

    public function tareas(): HasMany
    {
        return $this->hasMany(Tarea::class, 'proyecto_id');
    }

    public function historiales(): HasMany
    {
        return $this->hasMany(HistorialProyecto::class, 'proyecto_id')
            ->latest('created_at')
            ->latest('id');
    }

    public function comentarios(): HasMany
    {
        return $this->hasMany(ComentarioProyecto::class, 'proyecto_id')
            ->latest('created_at')
            ->latest('id');
    }

    public function scopeAccesiblesPor(Builder $consulta, Usuario $usuario): Builder
    {
        return $consulta->where(function (Builder $q) use ($usuario) {
            $q->where('encargado_id', $usuario->id)
                ->orWhereHas('colaboradores', function (Builder $sub) use ($usuario) {
                    $sub->where('usuarios.id', $usuario->id);
                });
        });
    }

    public function esEncargado(Usuario $usuario): bool
    {
        return (int) $this->encargado_id === (int) $usuario->id;
    }

    public function esColaborador(Usuario $usuario): bool
    {
        return $this->colaboradores()->where('usuarios.id', $usuario->id)->exists();
    }

    public function esMiembro(Usuario $usuario): bool
    {
        return $this->esEncargado($usuario) || $this->esColaborador($usuario);
    }

    public function todosLosMiembros(): Collection
    {
        $this->loadMissing(['encargado', 'colaboradores']);

        return collect([$this->encargado])
            ->merge($this->colaboradores)
            ->filter()
            ->unique('id')
            ->values();
    }

    public function cantidadTareasPendientes(): int
    {
        return $this->tareas()->where('estado', '!=', Tarea::ESTADO_FINALIZADO)->count();
    }

    public function puedeFinalizarse(): bool
    {
        return $this->cantidadTareasPendientes() === 0;
    }

    public function etiquetaEstado(): string
    {
        return self::ESTADOS[$this->estado] ?? ucfirst($this->estado);
    }

    public function registrarHistorial(?Usuario $usuario, string $accion, string $descripcion, array $datosExtra = []): HistorialProyecto
    {
        return $this->historiales()->create([
            'usuario_id' => $usuario?->id,
            'accion' => $accion,
            'descripcion' => $descripcion,
            'datos_extra' => empty($datosExtra) ? null : $datosExtra,
        ]);
    }
}
