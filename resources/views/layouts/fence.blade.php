<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Заборы металлические и кованые в {{ $city->nominative_name }} и {{ $city->region->nominative_name }}</title>
    <meta name="description" content="Заборы на заказ, под ключ в {{ $city->nominative_name }} и {{ $city->region->nominative_name }}  Мы ставим заборы с профнастилом, 3d забор, металлические заборы, кованые заборы изготовление, окраска и монтаж. Производство заборов более 10 лет телефон - 8(950)-617-54-00 ">
    <meta name="keyword" content="кованый забор, кованый забор цена, кованые заборы дома, кованый забор для частного, купить кованый забор, забор кованый цена метра, изготовление кованых заборов, кованый забор стоимость, установить кованый забор, кованые заборы с доставкой, изготовление кованых заборов цена, стоимость изготовления кованых заборов, кованый забор по периметру сквера, цена кованых заборов для дома, кованый забор для частного дома цена, секционный кованый забор, металлические кованые заборы, металл кованые заборы, красивые кованые заборы, ковано кирпичный забор, кованый забор для палисадника, сколько стоит кованый забор, железные кованые заборы, кованый забор с профлистом, металлический забор, металлический забор цена, купить металлический забор, забор металлический за метр заборы, металлический забор цена за метр, металлический забор из профлиста, забор из профлиста с металлическими столбами, установка металлического забора, металлический забор из профлиста цена, забор металлический сварной, установка металлического забора цена, заборные секции, профильный забор, забор из профильной трубы, профильный забор цена, заборы профильные сварные">
    <link rel="stylesheet" href="css/style.css">


    <meta property="og:locale" content="ru_RU">
    <meta property="my" content="ru_RU">

    <meta property="og:type" content="website">

    <meta property="og:title" content="Ворота распашные металлические и кованые в {{ $city->nominative_name }} и {{ $city->region->nominative_name }}">

    <meta property="og:description" content="Заборы на заказ, под ключ в {{ $city->nominative_name }} и {{ $city->region->nominative_name }}  Мы ставим заборы с профнастилом, 3d забор, металлические заборы, кованые заборы изготовление, окраска и монтаж. Производство заборов более 10 лет телефон - 8(950)-617-54-00 ">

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
