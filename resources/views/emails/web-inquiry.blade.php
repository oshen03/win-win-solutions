@extends('emails.layouts.branded', [
    'title' => $heading,
    'preheader' => $summaryLine,
])

@section('content')
    <h1 style="margin:0 0 8px 0; font-size:19px; font-weight:700; color:#0b0b0b; line-height:1.3;">
        {{ $heading }}
    </h1>

    <p style="margin:0 0 20px 0; font-size:14px; color:#525252;">
        {{ $summaryLine }}
    </p>

    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="width:100%; border-collapse:collapse; border-top:1px solid #e7e5e4;">
        @foreach($details as $label => $value)
            @if($value !== null && $value !== '')
                <tr>
                    <td style="padding:10px 12px 10px 0; border-bottom:1px solid #f0efef; font-size:13px; font-weight:600; color:#525252; width:36%; vertical-align:top;">
                        {{ $label }}
                    </td>
                    <td style="padding:10px 0; border-bottom:1px solid #f0efef; font-size:14px; color:#0b0b0b; vertical-align:top; white-space:pre-line;">
                        {{ $value }}
                    </td>
                </tr>
            @endif
        @endforeach
    </table>

    @if(! empty($replyToEmail))
        <p style="margin:18px 0 0 0; font-size:12.5px; color:#737373;">
            Reply directly to this email to reach {{ $replyToName ?: $replyToEmail }}.
        </p>
    @endif
@endsection
