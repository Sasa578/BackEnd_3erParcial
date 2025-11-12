<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\LoginRequest; // <-- Importamos nuestro Request

class LoginController extends Controller
{
    /**
     * Muestra el formulario de login (usando la vista welcome).
     */
    public function showLoginForm()
    {
        // Retorna la vista que nos pediste
        return view('welcome');
    }

    /**
     * Maneja el intento de autenticación.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        // $request ya viene validado gracias a LoginRequest

        // Creamos un array con las credenciales para el 'attempt'
        // ¡OJO AQUÍ! Esta es la parte clave:
        // 1. El campo de 'username' es 'usuario' (coincide con tu BD).
        // 2. La key 'password' es especial: Auth tomará el valor de 'contrasena' 
        //    del formulario, lo hasheará y lo comparará con el campo 
        //    que definimos en el modelo Usuario (getAuthPassword()).
        $credentials = [
            'usuario' => $request->usuario,
            'password' => $request->contrasena 
        ];

        // Intentamos autenticar al usuario
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // Si tiene éxito, regenera la sesión
            $request->session()->regenerate();

            // Redirige al usuario a su "dashboard" (crearemos esta ruta después)
            return redirect()->intended('dashboard');
        }

        // Si falla, regresa al formulario de login con un error
        return back()->withErrors([
            'usuario' => 'El usuario o la contraseña son incorrectos.',
        ])->onlyInput('usuario'); // Devuelve solo el input de 'usuario'
    }

    /**
     * Cierra la sesión del usuario.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirige al inicio (nuestra página de login)
        return redirect('/');
    }
}