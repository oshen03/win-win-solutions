<?php
    $logoPath = public_path('images/brand/winwin-logo-pdf.png');
    $logoDataUri = is_file($logoPath)
        ? 'data:image/png;base64,' . base64_encode((string) file_get_contents($logoPath))
        : null;
    $subtitle = $subtitle ?? 'Real Estate, Land Development & Construction Engineering';
    $compact = (bool) ($compact ?? false);
    $logoHeight = $compact ? '42px' : '50px';
    $brandSize = $compact ? '15px' : '16.5px';
    $subSize = $compact ? '7.8px' : '8.2px';
    $addrSize = $compact ? '7.6px' : '8px';
    $darkHeader = (bool) ($darkHeader ?? false);
    $borderBottom = $compact ? '2px solid #b71c1c' : '3px solid #b71c1c';
?>
<div style="border-bottom: {{ $borderBottom }}; padding-bottom: {{ $compact ? '8px' : '11px' }}; margin-bottom: {{ $compact ? '12px' : '16px' }};">
    <table style="width: 100%; border-collapse: collapse; border: none; margin: 0;">
        <tr>
            @if($logoDataUri)
                <td style="width: {{ $compact ? '60px' : '70px' }}; border: none; padding: 0 10px 0 0; vertical-align: middle;">
                    @if($darkHeader)
                        <div style="background: #ffffff; padding: 6px; border-radius: 6px; display: inline-block;">
                            <img src="{{ $logoDataUri }}" alt="Win Win Solutions" style="height: {{ $logoHeight }}; width: auto; display: block;">
                        </div>
                    @else
                        <img src="{{ $logoDataUri }}" alt="Win Win Solutions" style="height: {{ $logoHeight }}; width: auto; display: block;">
                    @endif
                </td>
            @endif
            <td style="border: none; padding: 0; vertical-align: middle; width: {{ isset($rightContent) && $rightContent !== '' ? '58%' : 'auto' }};">
                <div style="font-size: {{ $brandSize }}; font-weight: bold; color: #b71c1c; letter-spacing: 0.4px; text-transform: uppercase; line-height: 1.15;">
                    WIN WIN SOLUTIONS COM (PVT) LTD
                </div>
                <div style="font-size: {{ $subSize }}; color: #4b5563; text-transform: uppercase; letter-spacing: 0.6px; margin-top: 2px;">
                    {{ $subtitle }} &bull; Reg. No: PV 00357665
                </div>
                <div style="font-size: {{ $addrSize }}; color: #4b5563; line-height: 1.38; margin-top: 3px;">
                    <strong>Reg. Office:</strong> No. 16, Perakumba Mawatha, Kegalle, 71000, Sri Lanka<br>
                    <strong>Branch Office:</strong> No. 08, Jubilee Shopping Mall, Kandy Road, Kegalle, 71000, Sri Lanka<br>
                    <strong>Call:</strong> 070 150 4210 &bull; <strong>WhatsApp:</strong> +94 74 258 6690 &bull; <strong>Email:</strong> winwinsolutions.services@gmail.com &bull; <strong>Web:</strong> https://winwinsolutions.lk
                </div>
            </td>
            @if(isset($rightContent) && $rightContent !== '')
                <td style="border: none; padding: 0 0 0 10px; vertical-align: top; text-align: right; font-size: {{ $compact ? '8.5px' : '9.5px' }}; color: #374151; width: 30%;">
                    {!! $rightContent !!}
                </td>
            @endif
        </tr>
    </table>
</div>
