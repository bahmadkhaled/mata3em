<h1 style="margin:0 0 16px;font-size:22px;color:#111827;">Subscription ended</h1>
<p style="margin:0 0 16px;color:#4b5563;">Hi {{ $tenant->name }}, your Mata3em subscription ended on {{ $endedAt }}.</p>
<p style="margin:0 0 24px;color:#4b5563;">Reactivate within <strong>30 days</strong> to keep your menu data and QR codes.</p>
<table role="presentation" cellpadding="0" cellspacing="0" border="0">
    <tr>
        <td style="border-radius:8px;background-color:#f97316;">
            <a href="{{ $resubscribeUrl }}" style="display:inline-block;padding:14px 28px;color:#ffffff;font-size:15px;font-weight:bold;text-decoration:none;">Resubscribe</a>
        </td>
    </tr>
</table>

