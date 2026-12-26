Win Win Solutions

Hello{{ ! empty($recipientName) ? ' ' . $recipientName : '' }},

@if($initiatedByAdmin)
A password reset was initiated for your Win Win Solutions account ({{ $recipientEmail }}).
@else
We received a request to reset the password for your Win Win Solutions account ({{ $recipientEmail }}).
@endif

Reset your password using the link below:
{{ $resetUrl }}

This link expires in {{ $expireMinutes }} minutes. If you did not request this, you can safely ignore this email.

--
Win Win Solutions
No. 08, Jubilee Shopping Mall, Kandy Road, Kegalle 71000, Sri Lanka
+94 74 258 6690 (WhatsApp) | +94 76 251 0250 | +94 70 150 4210
winwinsolutions.services@gmail.com | https://winwinsolutions.lk
