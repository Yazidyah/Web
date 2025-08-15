@props(['url'])
<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block;">
@if (trim($slot) === 'Khalansa')
<img class="logo" src="logo/AMBALAN PUTRA.png" alt="">
<img class="logo" src="logo/AMBALAN PUTRI.png" alt="">
@else
{{ $slot }}
@endif
</a>
</td>
</tr>
