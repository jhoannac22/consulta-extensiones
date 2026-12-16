<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DirectorySyncFailed extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public string $reason) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Falló la sincronización del directorio',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.directory-sync-failed',
        );
    }
}
