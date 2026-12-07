<?php

namespace App\Models;

use Database\Factories\UsuarioFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    /** @use HasFactory<UsuarioFactory> */
    use HasFactory, Notifiable;

    protected $table = 'usuarios';

    protected $authPasswordName = 'contrasena';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'nombre',
        'apellido',
        'nombre_usuario',
        'correo',
        'telefono',
        'contrasena',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'contrasena',
        'remember_token',
    ];

    protected static function newFactory(): UsuarioFactory
    {
        return UsuarioFactory::new();
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'correo_verificado_at' => 'datetime',
            'contrasena' => 'hashed',
        ];
    }

    public function getNombreCompletoAttribute(): string
    {
        return trim("{$this->nombre} {$this->apellido}");
    }

    public function getInicialesAttribute(): string
    {
        $inicialNombre = mb_substr($this->nombre ?? '', 0, 1);
        $inicialApellido = mb_substr($this->apellido ?? '', 0, 1);

        return mb_strtoupper($inicialNombre . $inicialApellido);
    }

    public function proyectosEncargados(): HasMany
    {
        return $this->hasMany(Proyecto::class, 'encargado_id');
    }

    public function proyectosColaborando(): BelongsToMany
    {
        return $this->belongsToMany(Proyecto::class, 'proyecto_usuario', 'usuario_id', 'proyecto_id')
            ->withTimestamps();
    }

    public function tareasAsignadas(): HasMany
    {
        return $this->hasMany(Tarea::class, 'asignado_a');
    }

    public function comentarios(): HasMany
    {
        return $this->hasMany(ComentarioProyecto::class, 'usuario_id');
    }

    public function historiales(): HasMany
    {
        return $this->hasMany(HistorialProyecto::class, 'usuario_id');
    }
}
