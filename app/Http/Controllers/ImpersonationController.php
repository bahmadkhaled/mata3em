<?php

namespace App\Http\Controllers;

use App\Models\Tenant\User;
use App\Support\ImpersonationLog;
use App\Support\TenantUrl;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ImpersonationController extends Controller
{
    public function authenticate(Request $request): RedirectResponse
    {
        if (! config('Mata3em.impersonation_enabled')) {
            abort(403);
        }

        $tenantId = session('impersonating_tenant');
        $userId = session('impersonating_user_id');

        if (! $tenantId || ! $userId || tenant()->id !== $tenantId) {
            abort(403, 'Invalid impersonation session.');
        }

        $user = User::query()->findOrFail($userId);
        Auth::guard('tenant')->login($user);

        session()->flash('success', 'You are impersonating this account. Click Stop to return.');

        return redirect()->route('tenant.dashboard');
    }

    public function stop(Request $request): RedirectResponse
    {
        $adminId = session('impersonated_by_admin');
        $tenantId = session('impersonating_tenant');

        if ($adminId && $tenantId) {
            ImpersonationLog::write("Admin #{$adminId} stopped impersonating tenant {$tenantId}");
        }

        session()->forget([
            'impersonating_tenant',
            'impersonating_user_id',
            'impersonated_by_admin',
        ]);

        Auth::guard('tenant')->logout();

        return redirect()->away(TenantUrl::central('admin/tenants'));
    }
}
