<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Лестницы под ключ в {{ $city->nominative_name }} и {{ $city->region->nominative_name }} - lestnici-pod-klyuch.ru</title>
    <meta name="description" content="Лестницы под ключ на металлическом каркасе изготовление, окраска и монтаж в {{ $city->nominative_name }} и {{ $city->region->nominative_name }}  Производство лестниц более 10 лет. телефон 8 (950)-617-54-00">
    <meta name="keyword" content=" Лестницы под ключ на металлическом каркасе изготовление, окраска и монтаж">
    <link rel="stylesheet" href="css/style1.css?v=1.6">
    <link rel="stylesheet" href="css/slider1.css">




    <meta property="og:locale" content="ru_RU">
    <meta property="my" content="ru_RU">

    <meta property="og:type" content="website">

    <meta property="og:title" content="Лестницы под ключ на металлическом каркасе изготовление, окраска и монтаж в {{ $city->nominative_name }} и {{ $city->region->nominative_name }}">

    <meta property="og:description" content="Лестницы под ключ на металлическом каркасе изготовление, окраска и монтаж в {{ $city->nominative_name }} и {{ $city->region->nominative_name }} -телефон 8 (950)-617-54-00">

    <meta property="og:url" content="lestnici-pod-klyuch.ru - Изготовление, окраска и монтаж лестниц">

    <meta property="og:site_name" content="Лестницы под ключ - lestnici-pod-klyuch.ru">

    <meta property="og:image" content="images/uploads/2021/09/photo_2021-09-14_13-57-12.jpg">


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
