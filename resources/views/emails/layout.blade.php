<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $subject ?? 'MoviYum' }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f3f4f6;font-family:Arial,Helvetica,sans-serif;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f3f4f6;padding:24px 12px;">
    <tr>
        <td align="center">
            <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="max-width:600px;width:100%;background-color:#ffffff;border-radius:12px;overflow:hidden;">
                <tr>
                    <td style="padding:32px 32px 16px;text-align:center;border-bottom:1px solid #f3f4f6;">
                        <p style="margin:0;font-size:28px;font-weight:bold;color:#f97316;">MoviYum</p>
                        <p style="margin:8px 0 0;font-size:13px;color:#6b7280;">Digital menus, one QR scan away</p>
                    </td>
                </tr>
                <tr>
                    <td style="padding:32px;color:#111827;font-size:15px;line-height:1.6;">
                        {{ $slot }}
                    </td>
                </tr>
                <tr>
                    <td style="padding:24px 32px;background-color:#f9fafb;text-align:center;border-top:1px solid #f3f4f6;">
                        <p style="margin:0 0 8px;font-size:12px;color:#9ca3af;">&copy; {{ date('Y') }} MoviYum. All rights reserved.</p>
                        <p style="margin:0 0 8px;font-size:11px;color:#9ca3af;">
                            <a href="#" style="color:#9ca3af;text-decoration:underline;">Unsubscribe</a>
                        </p>
                        <p style="margin:0;font-size:11px;color:#d1d5db;">Powered by MoviYum</p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>

