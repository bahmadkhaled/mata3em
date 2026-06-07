<h1 style="margin:0 0 16px;font-size:22px;color:#111827;">Subscription confirmed</h1>
<p style="margin:0 0 24px;color:#4b5563;">Hi {{ $tenant->name }}, thank you for subscribing to Mata3em.</p>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 24px;border:1px solid #e5e7eb;border-radius:8px;">
    <tr><td style="padding:12px 16px;border-bottom:1px solid #e5e7eb;"><strong>Plan</strong></td><td style="padding:12px 16px;border-bottom:1px solid #e5e7eb;text-align:right;">{{ $planName }}</td></tr>
    <tr><td style="padding:12px 16px;border-bottom:1px solid #e5e7eb;"><strong>Amount</strong></td><td style="padding:12px 16px;border-bottom:1px solid #e5e7eb;text-align:right;">{{ $amount }}</td></tr>
    <tr><td style="padding:12px 16px;border-bottom:1px solid #e5e7eb;"><strong>Billing</strong></td><td style="padding:12px 16px;border-bottom:1px solid #e5e7eb;text-align:right;">{{ ucfirst($billingCycle) }}</td></tr>
    @if ($nextBillingDate)
    <tr><td style="padding:12px 16px;border-bottom:1px solid #e5e7eb;"><strong>Next payment</strong></td><td style="padding:12px 16px;border-bottom:1px solid #e5e7eb;text-align:right;">{{ $nextBillingDate }}</td></tr>
    @endif
    @if ($cardLastFour)
    <tr><td style="padding:12px 16px;"><strong>Card</strong></td><td style="padding:12px 16px;text-align:right;">•••• {{ $cardLastFour }}</td></tr>
    @endif
</table>

