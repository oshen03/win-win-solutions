WIN WIN SOLUTIONS COM (PVT) LTD — ERP & BROKERING PORTAL
========================================================

Hello{{ ! empty($recipientName) ? ' ' . $recipientName : '' }},

@if($initiatedByAdmin)
A Super Administrator has initiated a password reset for your Win Win Solutions ERP account ({{ $recipientEmail }}).
@else
We received a request to reset the password for your Win Win Solutions ERP account ({{ $recipientEmail }}).
@endif

Reset your password using the link below:
{{ $resetUrl }}

This password reset link will expire in {{ $expireMinutes }} minutes.
If you did not request a password reset, no further action is required and your password remains unchanged.

--
Win Win Solutions Com (Pvt) Ltd (Reg. No: PV 00357665)
No. 16, Perakumba Mawatha, Kegalle, 71000, Sri Lanka
Hotline: 070 150 4210 | Web: https://winwinsolutions.lk
