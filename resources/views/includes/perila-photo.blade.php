@php
    $perilaSrc = $src ?? '';
    $perilaAlt = $alt ?? '';
    $perilaClass = trim('perila-photo ' . ($class ?? ''));
    $perilaLoading = $loading ?? 'lazy';
    $perilaPriority = $priority ?? null;
@endphp
<span class="{{ $perilaClass }}">
    <img class="perila-photo__image" src="{{ $perilaSrc }}" alt="{{ $perilaAlt }}" loading="{{ $perilaLoading }}" decoding="async"@if ($perilaPriority) fetchpriority="{{ $perilaPriority }}"@endif>
</span>
