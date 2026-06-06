@component('emails.layout', ['subject' => 'Reset your MoviYum password'])
    <h1 style="margin:0 0 16px;font-size:22px;color:#111827;">Reset your password</h1>
    <p style="margin:0 0 16px;color:#4b5563;">Hi {{ $user->name }},</p>
    <p style="margin:0 0 24px;color:#4b5563;">We received a request to reset the password for your MoviYum account. Click the button below to choose a new password.</p>
    <p style="margin:0 0 24px;text-align:center;">
        <a href="{{ $resetUrl }}" style="display:inline-block;background:#f97316;color:#ffffff;font-weight:bold;padding:14px 28px;border-radius:8px;text-decoration:none;">Reset Password</a>
    </p>
    <p style="margin:0 0 8px;color:#6b7280;font-size:13px;">This link expires in 60 minutes.</p>
    <p style="margin:0;color:#9ca3af;font-size:12px;">If you did not request a password reset, you can safely ignore this email.</p>
@endcomponent
