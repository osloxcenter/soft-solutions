<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class QuoteRequested extends Mailable
{
    use Queueable, SerializesModels;

    public array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function envelope(): Envelope
    {
        $typeLabel = $this->data['quote_type'] === 'products'
            ? 'Licences / Produits'
            : 'Formations Techniques';

        return new Envelope(
            subject: "[Soft Solutions Devis] {$typeLabel} — {$this->data['full_name']}",
            replyTo: [
                new Address($this->data['email'], $this->data['full_name']),
            ],
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.quote-requested',
            with: [
                'data' => $this->data,
            ],
        );
    }
}