<h1 style="margin:0 0 16px;font-size:22px;color:#111827;">Hi {{ $ownerName }}, your digital menu is live!</h1>
<p style="margin:0 0 24px;color:#4b5563;">Welcome to MoviYum. Your restaurant <strong>{{ $tenant->name }}</strong> is ready to go.</p>
<table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 24px;">
    <tr>
        <td style="border-radius:8px;background-color:#f97316;">
            <a href="{{ $dashboardUrl }}" style="display:inline-block;padding:14px 28px;color:#ffffff;font-size:15px;font-weight:bold;text-decoration:none;">Open your dashboard</a>
        </td>
    </tr>
</table>
<p style="margin:0 0 12px;font-weight:bold;color:#111827;">Quick start:</p>
<ol style="margin:0 0 24px;padding-left:20px;color:#4b5563;">
    <li style="margin-bottom:8px;">Add your first branch</li>
    <li style="margin-bottom:8px;">Build your menu</li>
    <li>Generate your QR code</li>
</ol>
@if ($trialDaysRemaining > 0)
<p style="margin:0;padding:12px 16px;background-color:#fff7ed;border-radius:8px;color:#9a3412;font-size:14px;">
    Your free trial includes <strong>{{ $trialDaysRemaining }} days</strong> remaining. Subscribe anytime from Billing to keep your menu live.
</p>
@endif

