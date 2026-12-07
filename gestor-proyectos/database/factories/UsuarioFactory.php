<?php

namespace Database\Factories;

use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<Usuario>
 */
class UsuarioFactory extends Factory
{
    protected $model = Usuario::class;

    protected static ?string $contrasena;

    public function definition(): array
    {
        return [
            'nombre' => fake()->firstName(),
            'apellido' => fake()->lastName(),
            'nombre_usuario' => fake()->unique()->userName(),
            'correo' => fake()->unique()->safeEmail(),
            'telefono' => fake()->numerify('55########'),
            'correo_verificado_at' => now(),
            'contrasena' => static::$contrasena ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }
}
