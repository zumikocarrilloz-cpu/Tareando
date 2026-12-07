<?php

namespace App\Support;

use Illuminate\Validation\Rule;

class ValidacionEspanol
{
    public static function reglasUsuario(?int $ignorarUsuarioId = null, bool $contrasenaObligatoria = true): array
    {
        return [
            'nombre' => ['required', 'string', 'min:2', 'max:80', 'regex:/^[\pL\s\-\']+$/u'],
            'apellido' => ['required', 'string', 'min:2', 'max:80', 'regex:/^[\pL\s\-\']+$/u'],
            'nombre_usuario' => [
                'required',
                'string',
                'min:3',
                'max:30',
                'alpha_dash',
                Rule::unique('usuarios', 'nombre_usuario')->ignore($ignorarUsuarioId),
            ],
            'correo' => [
                'required',
                'string',
                'email:rfc',
                'max:150',
                Rule::unique('usuarios', 'correo')->ignore($ignorarUsuarioId),
            ],
            'telefono' => ['required', 'string', 'regex:/^[0-9]{7,10}$/'],
            'contrasena' => $contrasenaObligatoria
                ? ['required', 'string', 'min:6', 'max:100', 'confirmed']
                : ['nullable', 'string', 'min:6', 'max:100', 'confirmed'],
        ];
    }

    public static function mensajes(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio y no puede estar vacío.',
            'string' => 'El campo :attribute debe ser texto válido.',
            'min.string' => 'El campo :attribute debe tener al menos :min caracteres.',
            'max.string' => 'El campo :attribute no puede superar los :max caracteres.',
            'min.numeric' => 'El campo :attribute debe ser al menos :min.',
            'max.numeric' => 'El campo :attribute no puede ser mayor a :max.',
            'numeric' => 'El campo :attribute debe ser un número válido.',
            'integer' => 'El campo :attribute debe ser un identificador numérico válido.',
            'email' => 'El campo :attribute debe ser un correo electrónico válido.',
            'unique' => 'Este :attribute ya está registrado en el sistema.',
            'alpha_dash' => 'El :attribute solo puede contener letras, números, guiones y guiones bajos.',
            'confirmed' => 'La confirmación de :attribute no coincide.',
            'in' => 'El valor seleccionado para :attribute no es válido.',
            'exists' => 'El :attribute seleccionado no existe.',
            'nombre.regex' => 'El nombre solo puede contener letras, espacios y guiones.',
            'apellido.regex' => 'El apellido solo puede contener letras, espacios y guiones.',
            'telefono.regex' => 'El teléfono debe contener solo números y tener entre 7 y 10 dígitos (máximo 10).',
        ];
    }

    public static function atributos(): array
    {
        return [
            'nombre' => 'nombre',
            'apellido' => 'apellido',
            'nombre_usuario' => 'nombre de usuario',
            'correo' => 'correo electrónico',
            'telefono' => 'teléfono',
            'contrasena' => 'contraseña',
            'usuario_o_correo' => 'correo o nombre de usuario',
            'descripcion' => 'descripción',
            'estado' => 'estado',
            'asignado_a' => 'encargado',
            'horas_estimadas' => 'horas estimadas',
            'horas_reales' => 'horas reales invertidas',
            'usuario_id' => 'colaborador',
            'contenido' => 'comentario',
            'tipo' => 'tipo de comentario',
        ];
    }
}
