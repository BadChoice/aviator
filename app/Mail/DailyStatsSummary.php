<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DailyStatsSummary extends Mailable
{
    use Queueable, SerializesModels;

    /** @param array<string, mixed> $summary */
    public function __construct(public readonly array $summary) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: "Resum diari de vendes — {$this->summary['date']}");
    }

    public function content(): Content
    {
        return new Content(view: 'emails.daily-stats-reminder', with: $this->summary);
    }
}
