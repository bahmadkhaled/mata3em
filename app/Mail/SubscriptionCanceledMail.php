<?php

namespace App\Mail;

use App\Models\Tenant;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SubscriptionCanceledMail extends Mailable implements ShouldQueue
{
    use Queueable;
    use SerializesModels;

    public function __construct(
        public Tenant $tenant,
        public string $resubscribeUrl,
        public string $endedAt,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Mata3em subscription has ended',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.subscription-canceled',
        );
    }
}
