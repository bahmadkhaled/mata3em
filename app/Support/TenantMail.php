<?php

namespace App\Support;

use App\Models\Tenant;
use App\Models\Tenant\User;

class TenantMail
{
    public static function ownerEmail(Tenant $tenant): ?string
    {
        $email = $tenant->getAttribute('email');

        if ($email) {
            return $email;
        }

        try {
            return $tenant->run(fn () => User::query()->value('email'));
        } catch (\Throwable) {
            return null;
        }
    }

    public static function billingUrl(Tenant $tenant): string
    {
        $domain = $tenant->domains->first()?->domain;
        $base = rtrim(config('app.url'), '/');
        $scheme = parse_url($base, PHP_URL_SCHEME) ?: 'http';
        $port = parse_url($base, PHP_URL_PORT);
        $portSuffix = $port ? ':'.$port : '';

        if ($domain) {
            return $scheme.'://'.$domain.$portSuffix.'/billing';
        }

        return $base.'/billing';
    }

    public static function billingPortalUrl(Tenant $tenant): string
    {
        return rtrim(self::billingUrl($tenant), '/').'/portal';
    }

    public static function dashboardUrl(Tenant $tenant): string
    {
        $domain = $tenant->domains->first()?->domain;
        $base = rtrim(config('app.url'), '/');
        $scheme = parse_url($base, PHP_URL_SCHEME) ?: 'http';
        $port = parse_url($base, PHP_URL_PORT);
        $portSuffix = $port ? ':'.$port : '';

        if ($domain) {
            return $scheme.'://'.$domain.$portSuffix.'/dashboard';
        }

        return $base.'/dashboard';
    }
}
