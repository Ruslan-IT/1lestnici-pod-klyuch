<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Пожарные лестницы и эвакуационные лестницы изготовление и монтаж в {{ $city->nominative_name }} и {{ $city->region->nominative_name }}</title>
    <meta name="description" content="Пожарные лестницы и эвакуационные лестницы изготовление и монтаж{{ $city->nominative_name }} и {{ $city->region->nominative_name }}  - 8(950)-617-54-00">


    <link rel="stylesheet" href="/css/style1.css?v=1.6">
    <link rel="stylesheet" href="/css/slider1.css">

    <meta property="og:locale" content="ru_RU">
    <meta property="my" content="ru_RU">

    <meta property="og:type" content="website">

    <meta property="og:title" content="Пожарные лестницы и эвакуационные лестницы изготовление и монтаж в {{ $city->nominative_name }} и {{ $city->region->nominative_name }}">

    <meta property="og:description" content="Пожарные лестницы и эвакуационные лестницы изготовление и монтаж{{ $city->nominative_name }} и {{ $city->region->nominative_name }}  - 8(950)-617-54-00">

    <meta property="og:url" content="https://lestnici-pod-klyuch.ru/fire">

    <meta property="og:site_name" content="Лестницы МТ Пожарные лестницы на заказ">

    <meta property="og:image" content="https://lestnici-pod-klyuch.ru/images/fire/1.jpg">

    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">

    <!-- Twitter card для совместимости с другими сервисами -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Лестницы МТ — Пожарные лестницы на заказ">
    <meta name="twitter:description" content="Изготовление и установка пожарных лестниц под ключ.">
    <meta name="twitter:image" content="https://lestnici-pod-klyuch.ru/images/fire/1.jpg">

    @include('includes.head')

</head>
<body>

<div class="wrapper">
    @include('includes.header')

    @yield('content')

    @include('includes.footer')
</div>



</body>
</html>

