<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function setLocale(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'locale' => ['required', 'in:en,ar,fr'],
        ]);

        session([
            'tenant_locale' => $validated['locale'],
            'tenant_rtl' => $validated['locale'] === 'ar',
        ]);

        return back();
    }
}
