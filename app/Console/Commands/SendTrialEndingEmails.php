<?php

namespace App\Console\Commands;

use App\Mail\TrialEndingMail;
use App\Models\Tenant;
use App\Support\TenantMail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;

class SendTrialEndingEmails extends Command
{
    protected $signature = 'moviyum:trial-ending-emails';

    protected $description = 'Send trial ending reminder emails to tenants whose trial ends within 3 days';

    public function handle(): int
    {
        $logPath = storage_path('logs/trial-emails.log');
        File::ensureDirectoryExists(dirname($logPath));

        $tenants = Tenant::query()
            ->where('is_active', true)
            ->whereNotNull('trial_ends_at')
            ->whereBetween('trial_ends_at', [now(), now()->addDays(3)])
            ->get()
            ->filter(fn (Tenant $tenant) => ! $tenant->subscribed('default'));

        foreach ($tenants as $tenant) {
            $email = TenantMail::ownerEmail($tenant);

            if (! $email) {
                continue;
            }

            Mail::to($email)->queue(new TrialEndingMail(
                $tenant,
                TenantMail::billingUrl($tenant),
            ));

            File::append($logPath, sprintf(
                "[%s] Trial ending email queued for tenant %s (%s)\n",
                now()->toDateTimeString(),
                $tenant->id,
                $email
            ));
        }

        $this->info("Queued {$tenants->count()} trial ending email(s).");

        return self::SUCCESS;
    }
}
