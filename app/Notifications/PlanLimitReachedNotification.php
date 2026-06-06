<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class PlanLimitReachedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $limitType,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $label = $this->limitType === 'branch' ? 'branch' : 'menu item';

        return [
            'type' => 'plan_limit',
            'message' => "You've reached your {$label} limit. Upgrade to add more.",
            'action_url' => '/billing',
            'action_label' => 'Upgrade plan',
        ];
    }
}
