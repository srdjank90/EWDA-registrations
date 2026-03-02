@props(['url'])

@php
    $logoPath = (string) get_option('app_logo', '/assets/images/all-logo.png');
    $logoUrl = str_starts_with($logoPath, 'http://') || str_starts_with($logoPath, 'https://')
        ? $logoPath
        : url($logoPath);
@endphp

<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block;">
<img src="{{ $logoUrl }}" width="225" alt="{{ config('app.name') }} logo" style="display: block; width: 225px; max-width: 225px; height: auto;">
</a>
</td>
</tr>
