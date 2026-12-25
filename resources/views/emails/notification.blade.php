@extends('emails.layouts.branded', [
    'title' => $subjectLine ?? 'Win Win Solutions Notification',
    'badgeText' => $badgeText ?? 'SYSTEM NOTIFICATION',
    'preheader' => \Illuminate\Support\Str::limit(strip_tags((string) ($bodyText ?? '')), 110),
])

@section('content')
    <h1 style="margin:0 0 12px 0; font-size:20px; font-weight:800; color:#0f172a; line-height:1.3;">
        {{ $subjectLine ?? 'Win Win Solutions Notification' }}
    </h1>

    @if(! empty($recipientName))
        <p style="margin:0 0 14px 0;">
            Hello {{ $recipientName }},
        </p>
    @endif

    <div style="margin:0 0 16px 0; white-space:pre-line; color:#334155;">{{ $bodyText }}</div>
@endsection
