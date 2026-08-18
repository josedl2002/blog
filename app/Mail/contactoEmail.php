<?php

namespace App\Mail;

use App\Models\Interesado;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class contactoEmail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Datos del interesado registrado.
     */
    public Interesado $interesado;

    /**
     * Create a new message instance.
     */
    public function __construct(Interesado $interesado)
    {
        $this->interesado = $interesado;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '¡Gracias por contactarnos! — Fundación Getsemaní',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'Email.contactoEmail',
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
