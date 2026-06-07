<?php

namespace App\Support;

use App\Models\Tenant;

class TenantUrl
{
    public static function base(Tenant $tenant): string
    {
        $domain = $tenant->domains()->first()?->domain
            ?? ($tenant->id.'.'.config('Mata3em.tenant_domain_suffix'));

        $appUrl = config('app.url');
        $scheme = parse_url($appUrl, PHP_URL_SCHEME) ?: 'http';
        $port = parse_url($appUrl, PHP_URL_PORT);
        $portSuffix = $port ? ':'.$port : '';

        return "{$scheme}://{$domain}{$portSuffix}";
    }

    public static function to(Tenant $tenant, string $path = '/'): string
    {
        return rtrim(self::base($tenant), '/').'/'.ltrim($path, '/');
    }

    public static function central(string $path = '/'): string
    {
        return rtrim(config('app.url'), '/').'/'.ltrim($path, '/');
    }
}
