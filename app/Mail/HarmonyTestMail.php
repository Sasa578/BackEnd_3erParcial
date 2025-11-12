<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class HarmonyTestMail extends Mailable
{
    use Queueable, SerializesModels;

    // Propiedades públicas para pasar datos a la vista
    public string $asunto;
    public string $mensaje;

    /**
     * Create a new message instance.
     */
    public function __construct(string $asunto, string $mensaje)
    {
        $this->asunto = $asunto;
        $this->mensaje = $mensaje;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        // Usamos el 'asunto' que recibimos
        return new Envelope(
            subject: $this->asunto,
        );
        // El 'from' se toma automáticamente de tu .env
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        // Pasamos el mensaje a la plantilla markdown
        return new Content(
            markdown: 'emails.harmony-test',
            with: [
                'mensaje' => $this->mensaje,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}