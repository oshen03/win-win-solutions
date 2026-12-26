@php
    $appUrl = rtrim((string) config('app.url', 'https://api.winwinsolutions.lk'), '/');
    $logoUrl = $logoUrl ?? ($appUrl . '/images/brand/winwin-logo-pdf.png');
    $siteUrl = rtrim((string) config('app.frontend_url', env('FRONTEND_URL', 'https://winwinsolutions.lk')), '/');
    $preheader = $preheader ?? 'Message from Win Win Solutions';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{ $title ?? 'Win Win Solutions' }}</title>
</head>
<body style="margin:0; padding:0; background-color:#f5f5f4; font-family:'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color:#18181b; -webkit-font-smoothing:antialiased;">
    <div style="display:none; max-height:0; overflow:hidden; mso-hide:all; font-size:1px; line-height:1px; color:#f5f5f4;">
        {{ $preheader }}
    </div>

    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#f5f5f4; width:100%; border-collapse:collapse;">
        <tr>
            <td align="center" style="padding:32px 16px;">
                <table role="presentation" width="560" cellspacing="0" cellpadding="0" border="0" style="width:100%; max-width:560px; background-color:#ffffff; border-radius:12px; overflow:hidden; border:1px solid #e7e5e4;">
                    {{-- Subtle Brand Accent Line --}}
                    <tr>
                        <td style="height:3px; background-color:#CB2C2D; font-size:0; line-height:0;">&nbsp;</td>
                    </tr>

                    {{-- Minimalist Header: Logo + "Win Win Solutions" --}}
                    <tr>
                        <td align="center" style="padding:28px 32px 20px 32px; border-bottom:1px solid #f0efef;">
                            <img src="{{ $logoUrl }}" alt="Win Win Solutions" height="42" style="height:42px; width:auto; display:block; margin:0 auto 10px auto; border:0;">
                            <div style="font-size:18px; font-weight:700; letter-spacing:0.2px; color:#0b0b0b; line-height:1.2;">
                                Win Win Solutions
                            </div>
                        </td>
                    </tr>

                    {{-- Email Body --}}
                    <tr>
                        <td style="padding:28px 32px; font-size:15px; line-height:1.65; color:#27272a;">
                            @yield('content')
                        </td>
                    </tr>

                    {{-- Minimalist Footer: Jubilee Building Address & Phone Numbers --}}
                    <tr>
                        <td align="center" style="background-color:#fafaf9; border-top:1px solid #f0efef; padding:22px 28px; font-size:12px; line-height:1.65; color:#525252;">
                            <div style="font-weight:600; color:#0b0b0b; margin-bottom:4px;">
                                Win Win Solutions
                            </div>
                            <div>
                                No. 08, Jubilee Shopping Mall, Kandy Road, Kegalle 71000, Sri Lanka
                            </div>
                            <div style="margin-top:6px;">
                                <a href="tel:+94742586690" style="color:#27272a; text-decoration:none; font-weight:600;">+94 74 258 6690</a> (WhatsApp)
                                &nbsp;&middot;&nbsp;
                                <a href="tel:+94762510250" style="color:#27272a; text-decoration:none;">+94 76 251 0250</a>
                                &nbsp;&middot;&nbsp;
                                <a href="tel:+94701504210" style="color:#27272a; text-decoration:none;">+94 70 150 4210</a>
                            </div>
                            <div style="margin-top:4px;">
                                <a href="mailto:winwinsolutions.services@gmail.com" style="color:#CB2C2D; text-decoration:none;">winwinsolutions.services@gmail.com</a>
                                &nbsp;&middot;&nbsp;
                                <a href="{{ $siteUrl }}" style="color:#525252; text-decoration:none;">winwinsolutions.lk</a>
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
