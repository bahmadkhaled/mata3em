@component('emails.layout', ['subject' => 'Verify your MoviYum email'])
    <h1 style="margin:0 0 16px;font-size:22px;color:#111827;">Verify your email</h1>
    <p style="margin:0 0 16px;color:#4b5563;">Hi {{ $user->name }},</p>
    <p style="margin:0 0 24px;color:#4b5563;">Please confirm your email address to access your MoviYum dashboard.</p>
    <p style="margin:0 0 24px;text-align:center;">
        <a href="{{ $verificationUrl }}" style="display:inline-block;background:#f97316;color:#ffffff;font-weight:bold;padding:14px 28px;border-radius:8px;text-decoration:none;">Verify Email</a>
    </p>
    <p style="margin:0;color:#9ca3af;font-size:12px;">If you did not create an account, you can safely ignore this email.</p>
@endcomponent
