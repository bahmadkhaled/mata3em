<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(): View
    {
        return view('admin.settings.index', [
            'platformName'    => AppSetting::get('platform_name', config('app.name', 'Mata3em')),
            'platformTagline' => AppSetting::get('platform_tagline', 'Digital QR Menus for MENA Restaurants'),
            'platformColor'   => AppSetting::get('platform_color', '#e8470a'),
            'platformLogo'    => AppSetting::get('platform_logo'),
            'contactEmail'    => AppSetting::get('contact_email', ''),
            'trialDays'       => AppSetting::get('trial_days', config('Mata3em.trial_days', 14)),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'platform_name'    => ['required', 'string', 'max:100'],
            'platform_tagline' => ['nullable', 'string', 'max:200'],
            'platform_color'   => ['required', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'contact_email'    => ['nullable', 'email', 'max:255'],
            'trial_days'       => ['nullable', 'integer', 'min:0', 'max:365'],
            'platform_logo'    => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('platform_logo')) {
            // Delete old logo if exists
            $old = AppSetting::get('platform_logo');
            if ($old && \Illuminate\Support\Facades\Storage::disk('public')->exists($old)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($old);
            }
            $path = $request->file('platform_logo')->store('platform', 'public');
            AppSetting::set('platform_logo', $path);
        }

        AppSetting::set('platform_name', $request->input('platform_name'));
        AppSetting::set('platform_tagline', $request->input('platform_tagline', ''));
        AppSetting::set('platform_color', $request->input('platform_color', '#e8470a'));
        AppSetting::set('contact_email', $request->input('contact_email', ''));
        AppSetting::set('trial_days', $request->input('trial_days', 14));

        return redirect()->route('admin.settings')->with('success', 'Platform settings saved successfully.');
    }
}
