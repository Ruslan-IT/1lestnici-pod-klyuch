@php
    $perilaSrc = $src ?? '';
    $perilaAlt = $alt ?? '';
    $perilaClass = trim('perila-photo ' . ($class ?? ''));
@endphp
<span class="{{ $perilaClass }}">
    <img class="perila-photo__image" src="{{ $perilaSrc }}" alt="{{ $perilaAlt }}" loading="lazy" decoding="async">
    <img class="perila-photo__logo" src="{{ asset('images/perila/logo-watermark.png') }}" alt="" aria-hidden="true" loading="lazy" decoding="async">
</span>
