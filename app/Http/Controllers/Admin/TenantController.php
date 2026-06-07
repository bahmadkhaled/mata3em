<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\CreateTenantOwner;
use App\Mail\NewTenantAdminMail;
use App\Mail\WelcomeTenantMail;
use App\Models\Plan;
use App\Models\Tenant;
use App\Models\Tenant\Analytic;
use App\Models\Tenant\Branch;
use App\Models\Tenant\Category;
use App\Models\Tenant\MenuItem;
use App\Models\Tenant\QrCode;
use App\Support\TenantMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TenantController extends Controller
{
    public function create(): View
    {
        return view('admin.tenants.create', [
            'plans' => Plan::query()->where('is_active', true)->orderBy('price_monthly')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'             => ['required', 'string', 'max:255'],
            'slug'             => ['required', 'string', 'max:63', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', 'unique:tenants,slug'],
            'phone'            => ['required', 'string', 'max:50'],
            'whatsapp_number'  => ['nullable', 'string', 'max:50'],
            'email'            => ['required', 'email', 'max:255'],
            'password'         => ['required', 'string', 'min:8', 'confirmed'],
            'plan_id'          => ['required', 'exists:plans,id'],
            'trial_days'       => ['nullable', 'integer', 'min:0', 'max:365'],
        ]);

        $slug   = Str::lower($validated['slug']);
        $domain = $slug . '.' . config('Mata3em.tenant_domain_suffix');

        $tenant = DB::transaction(function () use ($validated, $slug, $domain) {
            $trialDays = (int) ($validated['trial_days'] ?? config('Mata3em.trial_days', 14));

            $tenant = Tenant::query()->create([
                'id'            => $slug,
                'name'          => $validated['name'],
                'slug'          => $slug,
                'phone'         => $validated['phone'],
                'plan_id'       => $validated['plan_id'],
                'trial_ends_at' => now()->addDays($trialDays),
                'is_active'     => true,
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

        return redirect()
            ->route('admin.tenants.show', $tenant)
            ->with('success', "Tenant \"{$tenant->name}\" created successfully.");
    }

    public function index(Request $request): View
    {
        $query = Tenant::query()->with(['plan', 'domains']);

        if ($search = $request->string('search')->trim()->toString()) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if ($planId = $request->input('plan')) {
            $query->where('plan_id', $planId);
        }

        if ($status = $request->input('status')) {
            match ($status) {
                'active' => $query->where('is_active', true),
                'inactive' => $query->where('is_active', false),
                'trial' => $query->whereNotNull('trial_ends_at')->where('trial_ends_at', '>', now()),
                default => null,
            };
        }

        $tenants = $query->latest()->paginate(20)->withQueryString();
        $branchCounts = [];

        foreach ($tenants as $tenant) {
            $branchCounts[$tenant->id] = $this->tenantBranchCount($tenant);
        }

        return view('admin.tenants.index', [
            'tenants' => $tenants,
            'branchCounts' => $branchCounts,
            'plans' => Plan::query()->orderBy('price_monthly')->get(),
        ]);
    }

    public function show(Tenant $tenant): View
    {
        $tenant->load(['plan', 'domains']);
        $stats = $this->tenantStats($tenant);

        return view('admin.tenants.show', [
            'tenant' => $tenant,
            'stats' => $stats,
        ]);
    }

    public function suspend(Tenant $tenant): RedirectResponse
    {
        $tenant->update(['is_active' => false]);

        return back()->with('success', 'Tenant suspended.');
    }

    public function unsuspend(Tenant $tenant): RedirectResponse
    {
        $tenant->update(['is_active' => true]);

        return back()->with('success', 'Tenant unsuspended.');
    }

    public function destroy(Tenant $tenant): RedirectResponse
    {
        $databaseName = 'tenant_'.$tenant->id;

        $tenant->delete();

        try {
            DB::statement('DROP DATABASE IF EXISTS `'.$databaseName.'`');
        } catch (\Throwable) {
            // Stancl may have already dropped the database.
        }

        return redirect()
            ->route('admin.tenants')
            ->with('success', 'Tenant deleted.');
    }

    protected function tenantBranchCount(Tenant $tenant): int
    {
        try {
            return $tenant->run(fn () => Branch::query()->count());
        } catch (\Throwable) {
            return 0;
        }
    }

    protected function tenantStats(Tenant $tenant): array
    {
        $defaults = [
            'branches' => 0,
            'categories' => 0,
            'items' => 0,
            'qr_codes' => 0,
            'analytics' => 0,
        ];

        try {
            return $tenant->run(function () {
                return [
                    'branches' => Branch::query()->count(),
                    'categories' => Category::query()->count(),
                    'items' => MenuItem::query()->count(),
                    'qr_codes' => QrCode::query()->count(),
                    'analytics' => Analytic::query()->count(),
                ];
            });
        } catch (\Throwable) {
            return $defaults;
        }
    }
}
