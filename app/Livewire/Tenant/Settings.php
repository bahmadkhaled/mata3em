<?php

namespace App\Livewire\Tenant;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.tenant', ['title' => 'Settings'])]
class Settings extends Component
{
    use WithFileUploads;

    public string $name = '';

    public string $phone = '';

    public string $whatsapp = '';

    public string $default_locale = 'en';

    public string $brand_color = '#f97316';

    public bool $whiteLabel = false;

    public $logo;

    public string $custom_domain = '';

    public ?string $verification_token = null;

    public function mount(): void
    {
        $tenant = tenant();

        $this->name = $tenant->name ?? '';
        $this->phone = $tenant->phone ?? '';
        $this->whatsapp = (string) ($tenant->whatsapp ?? tenant('whatsapp') ?? '');
        $this->default_locale = (string) (tenant('default_locale') ?? 'en');
        $this->brand_color = (string) (tenant('brand_color') ?? '#f97316');
        $this->whiteLabel = (bool) (tenant('white_label') ?? false);
        $this->custom_domain = (string) (tenant('custom_domain') ?? '');
        $this->verification_token = tenant('custom_domain_verification_token');
    }

    public function saveCustomDomain(): void
    {
        $this->validate([
            'custom_domain' => ['required', 'string', 'max:255', 'regex:/^(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,}$/i'],
        ]);

        $tenant = tenant();
        $token = bin2hex(random_bytes(16));

        $tenant->put('custom_domain', strtolower($this->custom_domain));
        $tenant->put('custom_domain_verified', false);
        $tenant->put('custom_domain_verified_at', null);
        $tenant->put('custom_domain_verification_token', $token);
        $tenant->save();

        $this->verification_token = $token;

        $this->dispatch('toast', message: 'Domain saved. Add the DNS records below, then verify.', type: 'success');
    }

    public function checkDomainVerification(): void
    {
        $tenant = tenant();
        $domain = (string) ($tenant->custom_domain ?? '');
        $token = (string) ($tenant->custom_domain_verification_token ?? '');
        $target = config('Mata3em.tenants_cname_target');

        if ($domain === '' || $token === '') {
            $this->dispatch('toast', message: 'Save a custom domain first.', type: 'error');

            return;
        }

        $cnameOk = false;
        $cnameRecords = @dns_get_record($domain, DNS_CNAME) ?: [];

        foreach ($cnameRecords as $record) {
            if (isset($record['target']) && rtrim(strtolower($record['target']), '.') === rtrim(strtolower($target), '.')) {
                $cnameOk = true;
                break;
            }
        }

        $txtHost = '_Mata3em-verify.'.$domain;
        $txtOk = false;
        $txtRecords = @dns_get_record($txtHost, DNS_TXT) ?: [];

        foreach ($txtRecords as $record) {
            if (isset($record['txt']) && trim($record['txt']) === $token) {
                $txtOk = true;
                break;
            }
        }

        if (! $cnameOk || ! $txtOk) {
            $this->dispatch('toast',
                message: 'DNS records not found yet. DNS changes can take up to 24 hours to propagate.',
                type: 'error'
            );

            return;
        }

        $tenant->put('custom_domain_verified', true);
        $tenant->put('custom_domain_verified_at', now()->toIso8601String());
        $tenant->save();

        $tenant->domains()->firstOrCreate(['domain' => $domain]);

        $this->dispatch('toast', message: "Domain verified! Your menu is now live at {$domain}", type: 'success');
    }

    public function removeCustomDomain(): void
    {
        $tenant = tenant();
        $domain = (string) ($tenant->custom_domain ?? '');

        if ($domain !== '') {
            $tenant->domains()->where('domain', $domain)->delete();
        }

        $tenant->put('custom_domain', null);
        $tenant->put('custom_domain_verified', false);
        $tenant->put('custom_domain_verified_at', null);
        $tenant->put('custom_domain_verification_token', null);
        $tenant->save();

        $this->custom_domain = '';
        $this->verification_token = null;

        $this->dispatch('toast', message: 'Custom domain removed.', type: 'success');
    }

    public function saveGeneral(): void
    {
        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'whatsapp' => ['nullable', 'string', 'max:50'],
            'default_locale' => ['required', 'in:en,ar,fr'],
        ]);

        $tenant = tenant();
        $tenant->update([
            'name' => $this->name,
            'phone' => $this->phone ?: null,
        ]);
        $tenant->put('whatsapp', $this->whatsapp);
        $tenant->put('default_locale', $this->default_locale);
        $tenant->save();

        $this->dispatch('toast', message: 'General settings saved.', type: 'success');
    }

    public function saveAppearance(): void
    {
        $this->validate([
            'brand_color' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ]);

        $tenant = tenant();

        if ($this->logo) {
            $path = $this->logo->store('logos', 'public');
            $tenant->update(['logo' => $path]);
            $this->logo = null;
        }

        $tenant->put('brand_color', $this->brand_color);

        if (app(\App\Services\PlanLimits::class)->planAllowsWhiteLabel()) {
            $tenant->put('white_label', $this->whiteLabel);
        }

        $tenant->save();

        $this->dispatch('toast', message: 'Appearance settings saved.', type: 'success');
    }

    public function updatedWhiteLabel(bool $value): void
    {
        if (! app(\App\Services\PlanLimits::class)->planAllowsWhiteLabel()) {
            $this->whiteLabel = false;

            return;
        }

        $tenant = tenant();
        $tenant->put('white_label', $value);
        $tenant->save();
    }

    public function render()
    {
        return view('livewire.tenant.settings', [
            'tenant' => tenant()->load('plan'),
        ]);
    }
}
