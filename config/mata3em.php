<?php

return [
    'tenant_domain_suffix' => env('TENANT_DOMAIN_SUFFIX', 'localhost'),
    'central_domain' => env('CENTRAL_DOMAIN', 'localhost'),
    'contact_email' => env('Mata3em_CONTACT_EMAIL', 'hello@Mata3em.com'),
    'admin_email' => env('Mata3em_ADMIN_EMAIL', 'admin@Mata3em.com'),
    'trial_days' => (int) env('Mata3em_TRIAL_DAYS', 14),
    'tenants_cname_target' => env('TENANTS_CNAME_TARGET', 'tenants.Mata3em.com'),
    'impersonation_enabled' => env('IMPERSONATION_ENABLED', true),
];
