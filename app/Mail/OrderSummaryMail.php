<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class OrderSummaryMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "New Order {$this->order->order_number} — Rs. " . number_format((float) $this->order->total_amount, 2),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-summary',
        );
    }

    public function attachments(): array
    {
        $path = $this->order->receipt_image;
        if (! $path) {
            return [];
        }

        $disk = Storage::disk('local')->exists($path)
            ? 'local'
            : (Storage::disk('public')->exists($path) ? 'public' : null);

        if ($disk !== null) {
            return [
                Attachment::fromStorageDisk($disk, $path)
                    ->as("receipt-{$this->order->order_number}." . pathinfo($path, PATHINFO_EXTENSION)),
            ];
        }

        return [];
    }
}
