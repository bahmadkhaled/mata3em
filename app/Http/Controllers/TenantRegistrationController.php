<?php

namespace App\Http\Controllers;

use App\Jobs\CreateTenantOwner;
use App\Mail\NewTenantAdminMail;
use App\Mail\WelcomeTenantMail;
use App\Models\Plan;
use App\Models\Tenant;
use App\Support\TenantMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TenantRegistrationController extends Controller
{
    public function showForm(): View
    {
        return view('auth.register', [
            'plans' => Plan::query()->where('is_active', true)->orderBy('price_monthly')->get(),
            'selectedPlan' => request('plan'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:63', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', 'unique:tenants,slug'],
            'phone' => ['required', 'string', 'max:50'],
            'whatsapp_number' => ['nullable', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'plan_id' => ['required', 'exists:plans,id'],
        ]);

        $slug = Str::lower($validated['slug']);
        $domain = $slug.'.'.config('Mata3em.tenant_domain_suffix');

        $tenant = DB::transaction(function () use ($validated, $slug, $domain) {
            $tenant = Tenant::query()->create([
                'id' => $slug,
                'name' => $validated['name'],
                'slug' => $slug,
                'phone' => $validated['phone'],
                'plan_id' => $validated['plan_id'],
                'trial_ends_at' => now()->addDays(14),
                'is_active' => true,
            ]);

            $tenant->domains()->create(['domain' => $domain]);

            return $tenant;
        });

        $tenant->refresh();

        $tenant->put('email', $validated['email']);
        $tenant->put('onboarding_completed', false);

        if (! empty($validated['whatsapp_number'])) {
            $tenant->put('whatsapp_number', $validated['whatsapp_number']);
        }

        $tenant->save();

        $tenant->run(function () use ($validated) {
            CreateTenantOwner::dispatchSync(
                $validated['name'],
                $validated['email'],
                $validated['password'],
            );
        });

        $tenant->load('plan', 'domains');
        $trialDays = max(0, (int) now()->diffInDays($tenant->trial_ends_at, false));

        Mail::to($validated['email'])->queue(new WelcomeTenantMail(
            $tenant,
            $validated['name'],
            TenantMail::dashboardUrl($tenant),
            $trialDays,
        ));

        Mail::to(config('Mata3em.admin_email'))->queue(new NewTenantAdminMail(
            $tenant,
            $validated['email'],
            $tenant->plan?->name ?? 'Trial',
        ));

        $port = $request->getPort();
        $portSuffix = in_array($port, [80, 443], true) ? '' : ':'.$port;

        return redirect()->away(
            'http://'.$domain.$portSuffix.'/login?registered=1'
        );
    }
}
