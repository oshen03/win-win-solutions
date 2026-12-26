@extends('emails.layouts.branded', [
    'title' => $subjectLine ?? 'Win Win Solutions',
    'preheader' => \Illuminate\Support\Str::limit(strip_tags((string) ($bodyText ?? '')), 110),
])

@section('content')
    @if(! empty($subjectLine))
        <h1 style="margin:0 0 14px 0; font-size:18px; font-weight:700; color:#0b0b0b; line-height:1.35;">
            {{ $subjectLine }}
        </h1>
    @endif

    @if(! empty($recipientName))
        <p style="margin:0 0 12px 0;">
            Hello {{ $recipientName }},
        </p>
    @endif

    <div style="margin:0; white-space:pre-line; color:#27272a;">{{ $bodyText }}</div>
@endsection
