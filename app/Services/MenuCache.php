<?php

namespace App\Services;

use App\Models\Tenant\Branch;
use App\Models\Tenant\QrCode;
use Illuminate\Support\Facades\Cache;

class MenuCache
{
    public static function forgetForBranch(int $branchId): void
    {
        $tokens = QrCode::query()->where('branch_id', $branchId)->pluck('token');

        foreach ($tokens as $token) {
            foreach (['en', 'ar', 'fr'] as $locale) {
                Cache::forget(self::key($token, $locale));
            }
        }
    }

    public static function key(string $token, string $locale): string
    {
        return "menu_{$token}_{$locale}";
    }
}
