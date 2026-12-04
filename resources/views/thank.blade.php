@extends('layouts.app', ['title' => 'Главная страница'])
@section('content')
    <style>
        .modal__img {
            width: 33%;
        }
    </style>
<section class="modal modal--active" style="background-image: url('images/fonblock1-10.webp');">
    <div class="_container">
        <div class="modal__inner">
            <img class="modal__img" src="images/uploads/2021/09/photo_2021-09-14_13-57-12.jpg" alt="img">
            <h2 class="modal__title">Спасибо за заявку!</h2>
            <p class="modal__text">Мы свяжемся с вами в течение 30 минут</p>
{{--            <a href="{{ route('index', ['city' => $cityy->id ?? null]) }}" class="modal__btn btn" type="button">--}}
{{--                <img class="modal__btn-icon" src="images/modal-arrow.svg" alt="arrow">--}}
{{--                На главную--}}
{{--            </a>--}}
        </div>
    </div>
</section>
@endsection

{{--<script>
    window.setTimeout(function(){
        // Move to a new location or you can do something else
        window.location.href = "https://lestnici-pod-klyuch.ru?city=<?php echo $_GET['city'] ?>";
    }, 2000);
</script>--}}

