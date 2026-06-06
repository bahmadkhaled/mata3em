<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\ResetPasswordMail;
use App\Models\Tenant\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function showForgotForm(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::query()->where('email', $validated['email'])->first();

        if ($user) {
            $plainToken = Str::random(64);

            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $user->email],
                [
                    'token' => Hash::make($plainToken),
                    'created_at' => now(),
                ]
            );

            Mail::to($user->email)->queue(new ResetPasswordMail(
                $user,
                url('/reset-password/'.$plainToken.'?email='.urlencode($user->email))
            ));
        }

        return back()->with('status', __('If that email exists in our system, we sent a password reset link.'));
    }

    public function showResetForm(Request $request, string $token): View|RedirectResponse
    {
        if (! $request->filled('email')) {
            return redirect()->route('tenant.password.forgot');
        }

        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->string('email'),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $validated['email'])
            ->first();

        if (! $record || ! Hash::check($validated['token'], $record->token)) {
            return back()->withErrors(['email' => __('This password reset link is invalid.')]);
        }

        if (now()->diffInMinutes($record->created_at) > 60) {
            DB::table('password_reset_tokens')->where('email', $validated['email'])->delete();

            return back()->withErrors(['email' => __('This password reset link has expired.')]);
        }

        $user = User::query()->where('email', $validated['email'])->first();

        if (! $user) {
            return back()->withErrors(['email' => __('We could not find a user with that email address.')]);
        }

        $user->forceFill([
            'password' => $validated['password'],
        ])->save();

        DB::table('password_reset_tokens')->where('email', $validated['email'])->delete();

        event(new PasswordReset($user));

        Auth::guard('tenant')->login($user);
        $request->session()->regenerate();

        if (! (tenant('onboarding_completed') ?? false)) {
            return redirect('/onboarding/1')->with('success', __('Your password has been reset.'));
        }

        return redirect('/dashboard')->with('success', __('Your password has been reset.'));
    }
}
