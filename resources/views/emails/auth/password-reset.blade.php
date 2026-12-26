@extends('emails.layouts.branded', [
    'title' => 'Reset Your Password',
    'preheader' => "Use the link inside to reset your Win Win Solutions password (expires in {$expireMinutes} minutes).",
])

@section('content')
    <h1 style="margin:0 0 14px 0; font-size:19px; font-weight:700; color:#0b0b0b; line-height:1.3;">
        Reset Your Password
    </h1>

    <p style="margin:0 0 14px 0;">
        Hello{{ ! empty($recipientName) ? ' ' . $recipientName : '' }},
    </p>

    <p style="margin:0 0 20px 0;">
        @if($initiatedByAdmin)
            A password reset was initiated for your Win Win Solutions account (<strong>{{ $recipientEmail }}</strong>).
        @else
            We received a request to reset the password for your Win Win Solutions account (<strong>{{ $recipientEmail }}</strong>).
        @endif
        Click the button below to choose a new password.
    </p>

    <table role="presentation" cellspacing="0" cellpadding="0" border="0" style="margin:22px 0;">
        <tr>
            <td align="center" style="border-radius:999px; background-color:#CB2C2D;">
                <a href="{{ $resetUrl }}" target="_blank" style="display:inline-block; padding:12px 26px; font-size:14px; font-weight:600; color:#ffffff; text-decoration:none; border-radius:999px;">
                    Reset Password
                </a>
            </td>
        </tr>
    </table>

    <p style="margin:18px 0 8px 0; font-size:13px; color:#525252;">
        This link expires in <strong>{{ $expireMinutes }} minutes</strong>. If you did not expect this email, you can safely ignore it.
    </p>

    <p style="margin:14px 0 0 0; font-size:12px; color:#737373; word-break:break-all;">
        Direct link: <a href="{{ $resetUrl }}" style="color:#CB2C2D; text-decoration:underline;">{{ $resetUrl }}</a>
    </p>
@endsection
