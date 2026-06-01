<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ChatCompletionMail extends Mailable
{
    use Queueable, SerializesModels;

    public $leadData;
    public $priority;

    /**
     * Create a new message instance.
     */
    public function __construct($leadData, $priority = 'medium')
    {
        $this->leadData = $leadData;
        $this->priority = 'priority-' . $priority;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🚀 Novo Lead Capturado - ' . ($this->leadData['nome'] ?? 'Cliente') . ' - Ponto Sky',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.chat-completion',
            with: [
                'leadData' => $this->leadData,
                'priority' => $this->priority
            ]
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
