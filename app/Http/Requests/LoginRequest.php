<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado para hacer esta petición.
     */
    public function authorize(): bool
    {
        // Cambia esto a true para permitir que cualquiera intente el login
        return true; 
    }

    /**
     * Obtiene las reglas de validación que se aplican a la petición.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'usuario' => 'required|string',
            'contrasena' => 'required|string',
        ];
    }

    /**
     * Opcional: Mensajes de error personalizados
     */
    public function messages(): array
    {
        return [
            'usuario.required' => 'El campo de usuario es obligatorio.',
            'contrasena.required' => 'El campo de contraseña es obligatorio.',
        ];
    }
}