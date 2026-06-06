<?php

namespace App\Services;

use App\Models\Tenant\Branch;
use App\Models\Tenant\MenuItem;

class PlanLimits
{
    public function branchCount(): int
    {
        return Branch::query()->count();
    }

    public function itemCount(): int
    {
        return MenuItem::query()->count();
    }

    public function canAddBranch(): bool
    {
        $max = tenant()->plan?->max_branches ?? 0;

        return $this->branchCount() < $max;
    }

    public function canAddItem(): bool
    {
        $max = tenant()->plan?->max_items ?? 0;

        return $this->itemCount() < $max;
    }

    public function remainingBranches(): int
    {
        $max = tenant()->plan?->max_branches ?? 0;

        return max(0, $max - $this->branchCount());
    }

    public function remainingItems(): int
    {
        $max = tenant()->plan?->max_items ?? 0;

        return max(0, $max - $this->itemCount());
    }

    public function isOverLimit(): bool
    {
        return ! $this->canAddBranch() || ! $this->canAddItem();
    }

    public function maxBranches(): int
    {
        return tenant()->plan?->max_branches ?? 0;
    }

    public function maxItems(): int
    {
        return tenant()->plan?->max_items ?? 0;
    }

    public function canUseCustomDomain(): bool
    {
        return $this->planFeature('custom_domain');
    }

    public function canWhiteLabel(): bool
    {
        if (! $this->planFeature('white_label')) {
            return false;
        }

        return (bool) (tenant('white_label') ?? false);
    }

    public function planAllowsWhiteLabel(): bool
    {
        return $this->planFeature('white_label');
    }

    public function canExportPdf(): bool
    {
        return $this->planFeature('pdf_export');
    }

    public function getMaxLanguages(): int
    {
        $features = tenant()->plan?->features ?? [];

        if (is_array($features) && ! array_is_list($features)) {
            return (int) ($features['max_languages'] ?? 1);
        }

        return $this->planFeature('custom_domain') || $this->planFeature('pdf_export') ? 3 : 1;
    }

    protected function planFeature(string $key): bool
    {
        $features = tenant()->plan?->features ?? [];

        if (is_array($features) && array_is_list($features)) {
            return in_array($key, $features, true);
        }

        return (bool) ($features[$key] ?? false);
    }
}
