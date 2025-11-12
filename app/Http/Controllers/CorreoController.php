<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use App\Mail\HarmonyTestMail;
use App\Http\Requests\SendMailRequest; // <-- Nuestro Request

class CorreoController extends Controller
{
    /**
     * Muestra el formulario para enviar correo.
     */
    public function showMailForm(): View
    {
        // Crearemos esta vista en el siguiente paso
        return view('correo.form');
    }

    /**
     * Procesa el envío del correo.
     */
    public function sendMail(SendMailRequest $request): RedirectResponse
    {
        // $request ya viene validado gracias a SendMailRequest
        $datos = $request->validated();

        try {
            // Usamos nuestro Mailable
            Mail::to($datos['destinatario'])->send(new HarmonyTestMail(
                $datos['asunto'],
                $datos['mensaje']
            ));

            // Si todo sale bien, redirige de vuelta con un mensaje de éxito
            return redirect()->route('correo.form')->with('success', '¡Correo enviado exitosamente!');

        } catch (\Exception $e) {
            
            // Si falla (ej. config .env mal), regresa con un error
            return back()->withInput()->with('error', 'Error al enviar el correo: ' . $e->getMessage());
        }
    }
}