<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PosDailySalesMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  array<string, mixed>  $report
     */
    public function __construct(public array $report)
    {
    }

    public function envelope(): Envelope
    {
        $dateLabel = $this->report['date_label'] ?? ($this->report['report_date'] ?? 'Daily');
        $billsCount = (int) ($this->report['bills_count'] ?? 0);
        $total = number_format((float) ($this->report['total_sales'] ?? 0), 2);

        return new Envelope(
            subject: "Daily POS Sales ({$dateLabel}): {$billsCount} Bills | Rs. {$total} — Christi Trade Center",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.pos-daily-sales',
            with: [
                'report' => $this->report,
            ],
        );
    }
}
