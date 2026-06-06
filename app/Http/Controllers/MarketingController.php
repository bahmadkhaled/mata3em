<?php

namespace App\Http\Controllers;

use App\Mail\ContactFormMail;
use App\Models\AppSetting;
use App\Models\Plan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class MarketingController extends Controller
{
    public function home(): View
    {
        return view('marketing.home', [
            'plans'          => Plan::query()->where('is_active', true)->orderBy('price_monthly')->get(),
            'platformLogo'   => AppSetting::get('platform_logo'),
            'platformName'   => AppSetting::get('platform_name', 'Mata3em'),
            'platformColor'  => AppSetting::get('platform_color', '#e8470a'),
            'platformTagline'=> AppSetting::get('platform_tagline', 'Digital QR Menus for MENA Restaurants'),
        ]);
    }

    public function features(): View
    {
        return view('marketing.features', [
            'plans' => Plan::query()->where('is_active', true)->orderBy('price_monthly')->get(),
        ]);
    }

    public function pricing(): View
    {
        return view('marketing.pricing', [
            'plans' => Plan::query()->where('is_active', true)->orderBy('price_monthly')->get(),
        ]);
    }

    public function about(): View
    {
        return view('marketing.about', [
            'plans' => Plan::query()->where('is_active', true)->orderBy('price_monthly')->get(),
        ]);
    }

    public function demo(): View
    {
        return view('marketing.menu-demo');
    }

    public function contact(): View
    {
        return view('marketing.contact');
    }

    public function sendContact(Request $request): RedirectResponse
    {
        if ($request->filled('website')) {
            return back()->with('success', __('Thanks! We\'ll get back to you within 24 hours.'));
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'restaurant_name' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        Mail::to(config('moviyum.contact_email'))->queue(new ContactFormMail($validated));

        return back()->with('success', 'Thanks! We\'ll get back to you within 24 hours.');
    }
}
