<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\Tenant\User;
use App\Support\ImpersonationLog;
use App\Support\TenantUrl;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ImpersonationController extends Controller
{
    public function start(Request $request, string $tenantId): RedirectResponse
    {
        if (! config('moviyum.impersonation_enabled')) {
            abort(403, 'Impersonation is disabled.');
        }

        $admin = auth('admin')->user();
        $tenant = Tenant::query()->findOrFail($tenantId);

        $user = null;

        $tenant->run(function () use (&$user) {
            $user = User::query()->orderBy('id')->first();
        });

        if (! $user) {
            return back()->with('error', 'No tenant user found to impersonate.');
        }

        session([
            'impersonating_tenant' => $tenant->id,
            'impersonating_user_id' => $user->id,
            'impersonated_by_admin' => $admin->id,
        ]);

        ImpersonationLog::write("Admin #{$admin->id} started impersonating tenant {$tenant->id} ({$tenant->name})");

        return redirect()->away(TenantUrl::to($tenant, 'impersonation/authenticate'));
    }
}
