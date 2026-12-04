@php
    $maxUrl = trim((string) config('contacts.max_url'));
    $variant = $variant ?? 'header';
@endphp
@if ($variant === 'footer')
    <a class="footer__socials-link footer__socials-link--max" @if ($maxUrl !== '') href="{{ $maxUrl }}" target="_blank" rel="noopener noreferrer" @endif aria-label="MAX">
        <img class="footer__socials-icon footer__socials-icon--max" src="/images/max.svg" alt="" width="32" height="32">
    </a>
@elseif ($variant === 'about')
    <a class="about__info-btn" @if ($maxUrl !== '') href="{{ $maxUrl }}" target="_blank" rel="noopener noreferrer" @endif aria-label="MAX">
        <img class="max-icon" src="/images/max.svg" alt="" width="20" height="20">
        MAX
    </a>
@elseif ($variant === 'request')
    <a class="request__info-btn" @if ($maxUrl !== '') href="{{ $maxUrl }}" target="_blank" rel="noopener noreferrer" @endif aria-label="MAX">
        <img class="max-icon request__info-icon" src="/images/max.svg" alt="" width="20" height="20">
        MAX
    </a>
@else
    <a class="header-maks" @if ($maxUrl !== '') href="{{ $maxUrl }}" target="_blank" rel="noopener noreferrer" @endif aria-label="MAX">
        <img src="/images/max.svg" alt="" width="27" height="27">
    </a>
@endif
