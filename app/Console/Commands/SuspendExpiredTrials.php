<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class SuspendExpiredTrials extends Command
{
    protected $signature = 'Mata3em:suspend-expired-trials';

    protected $description = 'Suspend tenants with expired trials and no active subscription';

    public function handle(): int
    {
        $logPath = storage_path('logs/trial-suspensions.log');
        File::ensureDirectoryExists(dirname($logPath));

        $tenants = Tenant::query()
            ->where('is_active', true)
            ->whereNotNull('trial_ends_at')
            ->where('trial_ends_at', '<', now())
            ->get()
            ->filter(fn (Tenant $tenant) => ! $tenant->subscribed('default'));

        foreach ($tenants as $tenant) {
            $tenant->update(['is_active' => false]);

            File::append($logPath, sprintf(
                "[%s] Suspended tenant %s (trial ended %s)\n",
                now()->toDateTimeString(),
                $tenant->id,
                $tenant->trial_ends_at?->toDateTimeString()
            ));
        }

        $this->info("Suspended {$tenants->count()} tenant(s).");

        return self::SUCCESS;
    }
}
