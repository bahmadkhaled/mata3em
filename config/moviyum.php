<?php

return [
    'tenant_domain_suffix' => env('TENANT_DOMAIN_SUFFIX', 'localhost'),
    'central_domain' => env('CENTRAL_DOMAIN', 'localhost'),
    'contact_email' => env('MOVIYUM_CONTACT_EMAIL', 'hello@moviyum.com'),
    'admin_email' => env('MOVIYUM_ADMIN_EMAIL', 'admin@moviyum.com'),
    'trial_days' => (int) env('MOVIYUM_TRIAL_DAYS', 14),
    'tenants_cname_target' => env('TENANTS_CNAME_TARGET', 'tenants.moviyum.com'),
    'impersonation_enabled' => env('IMPERSONATION_ENABLED', true),
];
