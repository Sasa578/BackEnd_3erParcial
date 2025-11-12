<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest; // <-- Nuestro Request
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;   // <-- Para transacciones
use Illuminate\Support\Facades\Hash; // <-- Para hashear la contraseña
use Illuminate\View\View;

class RegisterController extends Controller
{
    /**
     * Muestra el formulario de registro.
     */
    public function showRegistrationForm(): View
    {
        // Crearemos esta vista 'auth.register' después
        return view('auth.register'); 
    }

    /**
     * Maneja la creación de un nuevo usuario.
     */
    public function register(RegisterRequest $request): RedirectResponse
    {
        // $request ya viene validado por RegisterRequest

        // Usamos una transacción para asegurar que si algo falla,
        // no se cree un usuario "huérfano" sin su perfil.
        try {
            DB::transaction(function () use ($request) {
                
                // 1. Crear el Usuario (para la autenticación)
                $usuario = Usuario::create([
                    'usuario' => $request->usuario,
                    'contrasena' => Hash::make($request->contrasena), // ¡Siempre hashear!
                ]);

                // 2. Crear la Persona (perfil) usando la relación
                // Esto es más limpio y asigna automáticamente el 'id_usuario'
                $usuario->persona()->create([
                    'nombres' => $request->nombres,
                    'apellidos' => $request->apellidos,
                    'email' => $request->email,
                    'fecha_nacimiento' => $request->fecha_nacimiento,
                    'telefono' => $request->telefono,
                ]);

                // 3. Iniciar sesión automáticamente
                Auth::login($usuario);

            }); // Fin de la transacción

        } catch (\Exception $e) {
            // Si algo salió mal en la transacción, regresa con un error
            return back()->withInput()->with('error', 'Hubo un error al crear la cuenta.');
        }

        // 4. Redirigir al dashboard si todo salió bien
        return redirect()->route('dashboard');
    }
}