<?php

namespace App\Observers;

use App\Models\Tenant\MenuItem;
use App\Services\MenuCache;

class MenuItemObserver
{
    public function saved(MenuItem $menuItem): void
    {
        $this->bustCache($menuItem);
    }

    public function deleted(MenuItem $menuItem): void
    {
        $this->bustCache($menuItem);
    }

    protected function bustCache(MenuItem $menuItem): void
    {
        $branchId = $menuItem->category?->branch_id;
        if ($branchId) {
            MenuCache::forgetForBranch($branchId);
        }
    }
}
