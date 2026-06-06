<?php

namespace App\Notifications;

use App\Mail\TrialEndingMail;
use App\Models\Tenant;
use App\Support\TenantMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class TrialEndingNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Tenant $tenant,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): TrialEndingMail
    {
        return (new TrialEndingMail($this->tenant, TenantMail::billingUrl($this->tenant)))
            ->to($notifiable->email);
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'trial_ending',
            'message' => 'Your trial ends in 3 days. Subscribe to keep your menu live.',
            'action_url' => '/billing',
            'action_label' => 'Upgrade now',
        ];
    }
}
