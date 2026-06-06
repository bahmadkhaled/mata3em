<?php

namespace App\Listeners;

use App\Events\TenantPlanUpdated;
use App\Services\TenantPlanSync;

class SyncTenantPlanFromSubscription
{
    public function __construct(
        protected TenantPlanSync $planSync,
    ) {}

    public function handle(TenantPlanUpdated $event): void
    {
        $this->planSync->syncFromSubscription($event->tenant);
    }
}
