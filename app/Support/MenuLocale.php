<?php

namespace App\Support;

use Illuminate\Http\Request;

class MenuLocale
{
    public const ALLOWED = ['en', 'ar', 'fr'];

    public static function resolve(Request $request): string
    {
        if ($request->filled('lang') && in_array($request->get('lang'), self::ALLOWED, true)) {
            return $request->get('lang');
        }

        $preferred = $request->getPreferredLanguage(self::ALLOWED);
        if ($preferred) {
            return $preferred;
        }

        $default = tenant('default_locale') ?? 'en';

        return in_array($default, self::ALLOWED, true) ? $default : 'en';
    }

    /**
     * @return array<int, string>
     */
    public static function availableForBranch(\App\Models\Tenant\Branch $branch): array
    {
        $available = [];

        foreach (self::ALLOWED as $locale) {
            if ($branch->getTranslation('name', $locale)) {
                $available[] = $locale;
            }
        }

        return $available ?: ['en'];
    }
}
