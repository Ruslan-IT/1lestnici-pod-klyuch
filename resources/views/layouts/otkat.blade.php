<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Откатные ворота в {{ $city->nominative_name }} и {{ $city->region->nominative_name }}</title>
    <meta name="description" content="Откатные ворота на заказ, под ключ {{ $city->nominative_name }} и {{ $city->region->nominative_name }} Изготовление, окраска и монтаж Откатные ворота с профнастилом, Откатные ворота металлические, Откатные ворота кованые. Производство откатных ворот более 10 лет. телефон - 8(950)-617-54-00">
    <meta name="keyword" content="раздвижные ворота откатные ворота, откатные ворота купить, вороты откатные цена, вороты откатные установка, установка откатных ворот, откатные ворота под ключ, откатные ворота под ключ цены, откатные вороты калиткой, сделать откатные вороты, откатные ворота с калиткой, откатные ворота ключ установкой, ворота откатные с электроприводом, выкатные ворота, раздвижные ворота для дачи, выдвижные ворота, раздвижные ворота на роликах, сдвижные ворота, изготовление откатных ворот, изготовление откатных ворот цена, производство откатных ворот, купить откатные ворота, откатные ворота цены, установка откатных ворот, откатные ворота под ключ, откатные ворота под ключ цена, кованые откатные ворота, ворота">
    <link rel="stylesheet" href="css/style.css">


    <meta property="og:locale" content="ru_RU">
    <meta property="my" content="ru_RU">

    <meta property="og:type" content="website">

    <meta property="og:title" content="Ворота распашные металлические и кованые в {{ $city->nominative_name }} и {{ $city->region->nominative_name }}">

    <meta property="og:description" content="Откатные ворота на заказ, под ключ {{ $city->nominative_name }} и {{ $city->region->nominative_name }} Изготовление, окраска и монтаж Откатные ворота с профнастилом, Откатные ворота металлические, Откатные ворота кованые. Производство откатных ворот более 10 лет. телефон - 8(950)-617-54-00">

    <meta property="og:url" content="https://lestnici-pod-klyuch.ru">

    <meta property="og:site_name" content="lestnici-pod-klyuch.ru">

    <meta property="og:image" content="https://lestnici-pod-klyuch.ru/images/hero-bg.png">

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
