<?php

namespace App\Livewire\Tenant;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class NotificationBell extends Component
{
    public function refreshNotifications(): void
    {
        //
    }

    public function markAsRead(string $id): void
    {
        $user = Auth::guard('tenant')->user();
        $user?->notifications()->where('id', $id)->first()?->markAsRead();
    }

    public function markAllAsRead(): void
    {
        Auth::guard('tenant')->user()?->unreadNotifications->markAsRead();
    }

    public function render()
    {
        $user = Auth::guard('tenant')->user();

        return view('livewire.tenant.notification-bell', [
            'notifications' => $user?->unreadNotifications()->latest()->take(10)->get() ?? collect(),
            'unreadCount' => $user?->unreadNotifications()->count() ?? 0,
        ]);
    }
}
