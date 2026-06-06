<?php

namespace App\Support;

class ApiLocale
{
    public static function resolve(): string
    {
        $locale = request()->header('Accept-Language', 'en');
        $locale = strtolower(substr($locale, 0, 2));

        return in_array($locale, ['en', 'ar', 'fr'], true) ? $locale : 'en';
    }
}
