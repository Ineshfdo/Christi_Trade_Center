<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class PosProductUpdatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public ?string $imageAbsolutePath;

    /**
     * @param  array<string, mixed>  $details
     */
    public function __construct(public array $details)
    {
        $this->imageAbsolutePath = $this->resolveImagePath($details['image_path'] ?? null);
    }

    public function envelope(): Envelope
    {
        $action = $this->details['action_label'] ?? 'Stock Updated';
        $code = $this->details['product_code'] ?? '';
        $name = $this->details['name'] ?? 'Product';
        $prefix = $code !== '' ? "[{$code}] " : '';

        return new Envelope(
            subject: "{$action}: {$prefix}{$name} — Christi Trade Center",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.pos-product-updated',
            with: [
                'details' => $this->details,
                'imageAbsolutePath' => $this->imageAbsolutePath,
            ],
        );
    }

    public function attachments(): array
    {
        if (! $this->imageAbsolutePath || ! is_file($this->imageAbsolutePath)) {
            return [];
        }

        $ext = pathinfo($this->imageAbsolutePath, PATHINFO_EXTENSION) ?: 'jpg';
        $code = preg_replace('/[^A-Za-z0-9_-]/', '', (string) ($this->details['product_code'] ?? 'product'));
        $filename = ($code !== '' ? $code : 'product') . '.' . $ext;

        return [
            Attachment::fromPath($this->imageAbsolutePath)->as($filename),
        ];
    }

    private function resolveImagePath(?string $relativePath): ?string
    {
        $path = trim((string) $relativePath);
        if ($path === '') {
            return null;
        }

        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->path($path);
        }

        $publicStorage = public_path('storage/' . ltrim($path, '/'));
        if (is_file($publicStorage)) {
            return $publicStorage;
        }

        $publicDirect = public_path(ltrim($path, '/'));
        if (is_file($publicDirect)) {
            return $publicDirect;
        }

        return null;
    }
}
