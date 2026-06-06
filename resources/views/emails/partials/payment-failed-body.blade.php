<h1 style="margin:0 0 16px;font-size:22px;color:#dc2626;">Payment failed</h1>
<p style="margin:0 0 16px;color:#4b5563;">Hi {{ $tenant->name }}, we couldn't process your payment of <strong>{{ $amount }}</strong>.</p>
<p style="margin:0 0 24px;padding:12px 16px;background-color:#fef2f2;border-radius:8px;color:#991b1b;font-size:14px;">
    Your menu will be suspended in <strong>3 days</strong> if payment is not updated.
</p>
<table role="presentation" cellpadding="0" cellspacing="0" border="0">
    <tr>
        <td style="border-radius:8px;background-color:#f97316;">
            <a href="{{ $billingPortalUrl }}" style="display:inline-block;padding:14px 28px;color:#ffffff;font-size:15px;font-weight:bold;text-decoration:none;">Update payment method</a>
        </td>
    </tr>
</table>

