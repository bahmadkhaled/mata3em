<h1 style="margin:0 0 16px;font-size:22px;color:#111827;">New restaurant registered</h1>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border:1px solid #e5e7eb;border-radius:8px;">
    <tr><td style="padding:10px 16px;border-bottom:1px solid #e5e7eb;"><strong>Name</strong></td><td style="padding:10px 16px;border-bottom:1px solid #e5e7eb;">{{ $tenant->name }}</td></tr>
    <tr><td style="padding:10px 16px;border-bottom:1px solid #e5e7eb;"><strong>Slug</strong></td><td style="padding:10px 16px;border-bottom:1px solid #e5e7eb;">{{ $tenant->slug }}</td></tr>
    <tr><td style="padding:10px 16px;border-bottom:1px solid #e5e7eb;"><strong>Plan</strong></td><td style="padding:10px 16px;border-bottom:1px solid #e5e7eb;">{{ $planName }}</td></tr>
    <tr><td style="padding:10px 16px;border-bottom:1px solid #e5e7eb;"><strong>Phone</strong></td><td style="padding:10px 16px;border-bottom:1px solid #e5e7eb;">{{ $tenant->phone ?? '—' }}</td></tr>
    <tr><td style="padding:10px 16px;border-bottom:1px solid #e5e7eb;"><strong>Email</strong></td><td style="padding:10px 16px;border-bottom:1px solid #e5e7eb;">{{ $ownerEmail }}</td></tr>
    <tr><td style="padding:10px 16px;"><strong>Registered</strong></td><td style="padding:10px 16px;">{{ $tenant->created_at?->format('M j, Y g:i A') }}</td></tr>
</table>

