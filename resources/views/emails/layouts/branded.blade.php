@php
    $appUrl = rtrim((string) config('app.url', 'https://api.winwinsolutions.lk'), '/');
    $logoUrl = $logoUrl ?? ($appUrl . '/images/brand/winwin-logo-pdf.png');
    $siteUrl = rtrim((string) config('app.frontend_url', env('FRONTEND_URL', 'https://winwinsolutions.lk')), '/');
    $badgeText = $badgeText ?? 'WIN WIN ERP';
    $preheader = $preheader ?? 'Official communication from Win Win Solutions Com (Pvt) Ltd.';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{ $title ?? 'Win Win Solutions' }}</title>
</head>
<body style="margin:0; padding:0; background-color:#f1f5f9; font-family:'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color:#1e293b; -webkit-font-smoothing:antialiased;">
    {{-- Hidden preheader preview text --}}
    <div style="display:none; max-height:0; overflow:hidden; mso-hide:all; font-size:1px; line-height:1px; color:#f1f5f9;">
        {{ $preheader }}
    </div>

    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#f1f5f9; width:100%; border-collapse:collapse;">
        <tr>
            <td align="center" style="padding:28px 16px;">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0" style="width:100%; max-width:600px; background-color:#ffffff; border-radius:14px; overflow:hidden; border:1px solid #e2e8f0; box-shadow:0 4px 18px rgba(15, 23, 42, 0.08);">
                    {{-- Crimson Top Accent Stripe --}}
                    <tr>
                        <td style="height:5px; background-color:#E53935; font-size:0; line-height:0;">&nbsp;</td>
                    </tr>

                    {{-- Dark Executive Branded Header with Company Logo --}}
                    <tr>
                        <td style="background-color:#111318; padding:24px 32px;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="width:100%; border-collapse:collapse;">
                                <tr>
                                    <td valign="middle" style="width:76px; padding-right:16px;">
                                        <div style="background-color:#ffffff; padding:8px 10px; border-radius:10px; display:inline-block; line-height:0;">
                                            <img src="{{ $logoUrl }}" alt="Win Win Solutions" height="44" style="height:44px; width:auto; display:block; border:0;">
                                        </div>
                                    </td>
                                    <td valign="middle" style="text-align:left;">
                                        <div style="font-size:16px; font-weight:800; letter-spacing:0.6px; color:#ffffff; text-transform:uppercase; line-height:1.25;">
                                            WIN WIN SOLUTIONS
                                        </div>
                                        <div style="font-size:11px; font-weight:600; letter-spacing:0.8px; color:#f87171; text-transform:uppercase; margin-top:3px;">
                                            COM (PVT) LTD &bull; ERP &amp; BROKERING PORTAL
                                        </div>
                                        <div style="font-size:11px; color:#94a3b8; margin-top:2px;">
                                            Real Estate, Land Development &amp; Construction Engineering
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Optional Category Pill Row --}}
                    @if(! empty($badgeText))
                        <tr>
                            <td style="padding:24px 32px 0 32px;">
                                <span style="display:inline-block; background-color:#fef2f2; color:#b91c1c; border:1px solid #fecaca; font-size:11px; font-weight:700; letter-spacing:0.9px; text-transform:uppercase; padding:5px 12px; border-radius:999px;">
                                    {{ $badgeText }}
                                </span>
                            </td>
                        </tr>
                    @endif

                    {{-- Main Content --}}
                    <tr>
                        <td style="padding:18px 32px 28px 32px; font-size:15px; line-height:1.65; color:#334155;">
                            @yield('content')
                        </td>
                    </tr>

                    {{-- Divider --}}
                    <tr>
                        <td style="padding:0 32px;">
                            <div style="height:1px; background-color:#e2e8f0; font-size:0; line-height:0;">&nbsp;</div>
                        </td>
                    </tr>

                    {{-- Branded Company Footer --}}
                    <tr>
                        <td style="background-color:#f8fafc; padding:22px 32px; text-align:left; font-size:12px; line-height:1.6; color:#64748b;">
                            <div style="font-weight:700; color:#0f172a; font-size:12.5px; margin-bottom:4px;">
                                WIN WIN SOLUTIONS COM (PVT) LTD <span style="font-weight:500; color:#64748b;">&bull; Reg. No: PV 00357665</span>
                            </div>
                            <div>
                                <strong>Reg. Office:</strong> No. 16, Perakumba Mawatha, Kegalle, 71000, Sri Lanka<br>
                                <strong>Branch Office:</strong> No. 08, Jubilee Shopping Mall, Kandy Road, Kegalle, 71000, Sri Lanka
                            </div>
                            <div style="margin-top:6px;">
                                <strong>Hotline:</strong> 070 150 4210 &bull;
                                <strong>WhatsApp:</strong> +94 74 258 6690 &bull;
                                <strong>Web:</strong>
                                <a href="{{ $siteUrl }}" style="color:#b91c1c; text-decoration:none; font-weight:600;">winwinsolutions.lk</a>
                            </div>
                            <div style="margin-top:10px; font-size:11px; color:#94a3b8;">
                                This is an automated system email from Win Win Solutions ERP. Please do not reply directly to this message.
                            </div>
                        </td>
                    </tr>
                </table>

                <div style="margin-top:14px; font-size:11px; color:#94a3b8; text-align:center;">
                    &copy; {{ date('Y') }} Win Win Solutions Com (Pvt) Ltd. All rights reserved.
                </div>
            </td>
        </tr>
    </table>
</body>
</html>
