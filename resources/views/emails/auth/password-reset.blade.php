@extends('emails.layouts.branded', [
    'title' => 'Reset Your Win Win Solutions ERP Password',
    'badgeText' => 'ACCOUNT SECURITY',
    'preheader' => "Use the secure link inside to reset your Win Win Solutions ERP password (expires in {$expireMinutes} minutes).",
])

@section('content')
    <h1 style="margin:0 0 12px 0; font-size:21px; font-weight:800; color:#0f172a; line-height:1.3;">
        Password Reset Request
    </h1>

    <p style="margin:0 0 14px 0;">
        Hello{{ ! empty($recipientName) ? ' ' . $recipientName : '' }},
    </p>

    <p style="margin:0 0 18px 0;">
        @if($initiatedByAdmin)
            A <strong>Super Administrator</strong> has initiated a password reset for your <strong>Win Win Solutions ERP</strong> account (<span style="color:#0f172a; font-weight:600;">{{ $recipientEmail }}</span>).
        @else
            We received a request to reset the password for your <strong>Win Win Solutions ERP</strong> account (<span style="color:#0f172a; font-weight:600;">{{ $recipientEmail }}</span>).
        @endif
        Click the button below to choose a new password.
    </p>

    {{-- Primary Crimson CTA Button --}}
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" style="margin:24px 0;">
        <tr>
            <td align="center" style="border-radius:8px; background-color:#E53935;">
                <a href="{{ $resetUrl }}" target="_blank" style="display:inline-block; padding:13px 28px; font-size:15px; font-weight:700; color:#ffffff; text-decoration:none; border-radius:8px; letter-spacing:0.2px;">
                    Reset My Password
                </a>
            </td>
        </tr>
    </table>

    {{-- Security Callout Box --}}
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="width:100%; background-color:#fffbeb; border:1px solid #fde68a; border-left:4px solid #d97706; border-radius:8px; margin:20px 0;">
        <tr>
            <td style="padding:14px 16px; font-size:13px; line-height:1.55; color:#92400e;">
                <strong>Security Notice:</strong> This password reset link will expire in <strong>{{ $expireMinutes }} minutes</strong> and can only be used once. If you did not expect this email, you can safely ignore it — your current password will remain unchanged.
            </td>
        </tr>
    </table>

    {{-- Fallback Copyable URL --}}
    <p style="margin:18px 0 6px 0; font-size:12.5px; color:#64748b;">
        If the button above doesn't work, copy and paste this URL into your browser:
    </p>
    <p style="margin:0; padding:10px 12px; background-color:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; font-size:12px; line-height:1.45; word-break:break-all; color:#475569;">
        <a href="{{ $resetUrl }}" style="color:#b91c1c; text-decoration:underline;">{{ $resetUrl }}</a>
    </p>
@endsection
