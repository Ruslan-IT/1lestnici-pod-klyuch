<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Отделка лестниц в  {{ $city->nominative_name }} и {{ $city->region->nominative_name }}</title>
    <meta name="description" content="Откатные ворота на заказ, под ключ {{ $city->nominative_name }} и {{ $city->region->nominative_name }} Изготовление, окраска и монтаж Откатные ворота с профнастилом, Откатные ворота металлические, Откатные ворота кованые. Производство откатных ворот более 10 лет. телефон - 8(950)-617-54-00">


    <link rel="stylesheet" href="css/style1.css?v=1.6">
    <link rel="stylesheet" href="css/slider1.css">

    <meta property="og:locale" content="ru_RU">
    <meta property="my" content="ru_RU">

    <meta property="og:type" content="website">

    <meta property="og:title" content="Отделка лестниц в {{ $city->nominative_name }} и {{ $city->region->nominative_name }}">

    <meta property="og:description" content=" Деревянные лестницы в городе Собственное производство: столярный цех и сварочная мастерская; Сделаем лестницу любой сложности под ключ; Примеры работ на сайте. Выезд инженера. Звоните! ЗАКАЖИТЕ РАСЧЕТ ЛЕСТНИЦЫ! телефон - 8(950)-617-54-00">

    <meta property="og:url" content="">

    <meta property="og:site_name" content="">

    <meta property="og:image" content="">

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

