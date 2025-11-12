<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password; // Para reglas de contraseña fuertes

class RegisterRequest extends FormRequest
{
    /**
     * Autoriza la petición. Todos pueden intentar registrarse.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Reglas de validación para el registro.
     */
    public function rules(): array
    {
        return [
            // Datos de Persona
            'nombres' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:personas,email', // Único en la tabla personas

            // Datos de Usuario
            'usuario' => 'required|string|max:100|unique:usuarios,usuario', // Único en la tabla usuarios
            'contrasena' => [
                'required',
                'confirmed', // Requiere un campo 'contrasena_confirmation'
                Password::min(8) // Regla de Laravel para contraseñas seguras
            ],

            // Campos opcionales (puedes añadir 'required' si lo son)
            'fecha_nacimiento' => 'nullable|date',
            'telefono' => 'nullable|string|max:20',
        ];
    }
}