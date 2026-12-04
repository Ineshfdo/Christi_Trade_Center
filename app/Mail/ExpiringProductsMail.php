<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class ExpiringProductsMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Collection $expiringProducts,
        public int $alertDays = 30
    ) {
    }

    public function envelope(): Envelope
    {
        $count = $this->expiringProducts->count();

        return new Envelope(
            subject: "Product Expiry Alert: {$count} item(s) expiring within {$this->alertDays} days",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.expiring-products',
        );
    }
}
