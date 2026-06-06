<h1 style="margin:0 0 16px;font-size:22px;color:#111827;">Your trial ends in 3 days</h1>
<p style="margin:0 0 16px;color:#4b5563;">Hi {{ $tenant->name }}, your MoviYum trial ends on <strong>{{ $tenant->trial_ends_at?->format('M j, Y') }}</strong>. Subscribe now to keep your menu online.</p>
<p style="margin:0 0 16px;color:#4b5563;">Without a subscription you may lose:</p>
<ul style="margin:0 0 24px;padding-left:20px;color:#4b5563;">
    <li>Public menu &amp; QR codes</li>
    <li>Menu editing &amp; analytics</li>
    <li>WhatsApp ordering links</li>
</ul>
<table role="presentation" cellpadding="0" cellspacing="0" border="0">
    <tr>
        <td style="border-radius:8px;background-color:#f97316;">
            <a href="{{ $billingUrl }}" style="display:inline-block;padding:14px 28px;color:#ffffff;font-size:15px;font-weight:bold;text-decoration:none;">Upgrade now</a>
        </td>
    </tr>
</table>

