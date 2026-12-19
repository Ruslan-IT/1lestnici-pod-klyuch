<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ограждения и перила в {{ $city->nominative_name }} и {{ $city->region->nominative_name }}</title>
    <meta name="description" content="Ограждения и перила на заказ в {{ $city->nominative_name }} и {{ $city->region->nominative_name }} телефон - 8(950)-617-54-00">

    <link rel="stylesheet" href="{{ asset('css/style1.css') }}?v=1.6">
    <link rel="stylesheet" href="{{ asset('css/slider1.css') }}">

    <meta property="og:locale" content="ru_RU">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Ограждения и перила в {{ $city->nominative_name }} и {{ $city->region->nominative_name }}">
    <meta property="og:description" content="Ограждения и перила на заказ. Телефон - 8(950)-617-54-00">

    @include('includes.head')
    <link rel="stylesheet" href="{{ asset('css/perila.css') }}?v=7">
</head>
<body>
<div class="wrapper">
    @include('includes.header')
    @yield('content')
    @include('includes.footer')
</div>
<script>
(function () {
    function syncPerilaVideos() {
        document.querySelectorAll('.perila-videos__frame').forEach(function (frame) {
            var iframe = frame.querySelector('iframe');
            if (!iframe) return;
            var w = frame.clientWidth;
            if (!w) return;
            var h = frame.clientHeight || Math.round(w * 9 / 16);
            iframe.setAttribute('width', String(w));
            iframe.setAttribute('height', String(h));
            iframe.style.width = w + 'px';
            iframe.style.height = h + 'px';
        });
    }

    var timer;
    function scheduleSync() {
        clearTimeout(timer);
        timer = setTimeout(syncPerilaVideos, 100);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', syncPerilaVideos);
    } else {
        syncPerilaVideos();
    }
    window.addEventListener('resize', scheduleSync);
    window.addEventListener('orientationchange', scheduleSync);

    if (typeof ResizeObserver !== 'undefined') {
        document.querySelectorAll('.perila-videos__frame').forEach(function (frame) {
            new ResizeObserver(scheduleSync).observe(frame);
        });
    }

    document.addEventListener('click', function (event) {
        var button = event.target.closest('.perila-videos__play');
        if (!button) return;
        var frame = button.closest('.perila-videos__frame');
        var src = button.getAttribute('data-embed');
        if (!frame || !src || frame.querySelector('iframe')) return;

        var iframe = document.createElement('iframe');
        iframe.className = 'perila-videos__media';
        iframe.src = src;
        iframe.title = button.getAttribute('data-title') || 'Видео';
        iframe.setAttribute('allow', 'clipboard-write; autoplay; fullscreen; picture-in-picture');
        iframe.setAttribute('allowfullscreen', '');
        iframe.referrerPolicy = 'strict-origin-when-cross-origin';
        frame.innerHTML = '';
        frame.appendChild(iframe);
        syncPerilaVideos();
    });
})();
</script>
</body>
</html>
