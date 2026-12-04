<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Лестницы парящие и консольные изготовление окраска и монтаж в {{ $city->nominative_name }} и {{ $city->region->nominative_name }}</title>
    <meta name="description" content="Лестницы парящие и консольные изготовление окраска и монтаж {{ $city->nominative_name }} и {{ $city->region->nominative_name }} телефон - 8(950)-617-54-00">


    <link rel="stylesheet" href="css/style1.css?v=1.6">
    <link rel="stylesheet" href="css/slider1.css">

    <meta property="og:locale" content="ru_RU">
    <meta property="my" content="ru_RU">

    <meta property="og:type" content="website">

    <meta property="og:title" content="Лестницы парящие и консольные изготовление окраска и монтаж в {{ $city->nominative_name }} и {{ $city->region->nominative_name }}">

    <meta property="og:description" content="Лестницы парящие и консольные изготовление окраска и монтаж телефон- 8(950)-617-54-00">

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

