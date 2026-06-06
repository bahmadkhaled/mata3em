<?php

namespace App\Mail;

use App\Models\Tenant;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SubscriptionStartedMail extends Mailable implements ShouldQueue
{
    use Queueable;
    use SerializesModels;

    public function __construct(
        public Tenant $tenant,
        public string $planName,
        public string $amount,
        public string $billingCycle,
        public ?string $nextBillingDate,
        public ?string $cardLastFour,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Subscription confirmed — {$this->planName} plan",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.subscription-started',
        );
    }
}
