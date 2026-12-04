@extends('layouts.fence')
@section('content')
    <main class="main">
        <section class="hero" style="background-image: url('images/hero-bg.png');">
            <div class="_container">
                <div class="hero__inner">
                    <div class="hero__headers">
                        <h1 class="hero__headers-title">Заборы</h1>
                        <h2 class="hero__headers-subtitle">на заказ в {{ $city->nominative_name }}</h2>
                    </div>
                    <div class="hero__form">
                        <h4 class="hero__form-title">Бесплатная консультация специалиста
                            <span>и предварительный расчёт</span></h4>
                        <form class="hero__form-block form" action="{{ route('send') }}" method="post">
                            @csrf
                            <span class="form__desc">Оставьте ваш номер:</span>
                            <input type="text" hidden name="city_id" value="{{ $city->id }}">
                            <input class="form__input" data-mask type="tel" name="phone" autocomplete="off" required
                                   placeholder="+ 7 (999)-999-99-99">
                            <label class="form__label">
                                <input class="form__checkbox" type="checkbox" required name="check"
                                       value="Даю согласие">
                                <span class="form__checkbox-style"></span>
                                Даю согласие на обработку персональных данных
                            </label>
                            <button class="form__btn btn open-modal" type="submit">Получить консультацию</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
        <div class="info">
            <div class="_container">
                <ul class="info__list">
                    <li class="info__list-item">
                        <img class="info__list-icon" src="images/info/info-1.svg" alt="icon">
                        <p class="info__list-text">Свой цех по производству ворот и заборов</p>
                    </li>
                    <li class="info__list-item">
                        <img class="info__list-icon" src="images/info/info-2.svg" alt="icon">
                        <p class="info__list-text">Сделаем ворота и заборы любой сложности под ключ</p>
                    </li>
                    <li class="info__list-item">
                        <img class="info__list-icon" src="images/info/info-3.svg" alt="icon">
                        <p class="info__list-text">Примеры работ на сайте. Выезд инженера.</p>
                    </li>
                </ul>
            </div>
        </div>
{{--        <section id="catalog" class="product">--}}
{{--            <div class="_container">--}}
{{--                <h2 class="product__title title">Мы производим для вас</h2>--}}
{{--                <div class="product__items">--}}
{{--                    <div class="product__item">--}}
{{--                        <a class="product__item-link" href="{{ route('otkat', ['city' => $city->id]) }}">--}}
{{--                            <img class="product__item-img" src="images/product/pic-3.jpg" alt="img">--}}
{{--                            <span class="product__item-name">Откатные ворота</span>--}}
{{--                        </a>--}}
{{--                    </div>--}}
{{--                    <div class="product__item">--}}
{{--                        <a class="product__item-link" href="{{ route('fence', ['city' => $city->id]) }}">--}}
{{--                            <img class="product__item-img" src="images/product/pic-4.jpg" alt="img">--}}
{{--                            <span class="product__item-name">Кованый забор</span>--}}
{{--                        </a>--}}
{{--                    </div>--}}
{{--                    <div class="product__item">--}}
{{--                        <a class="product__item-link" href="{{ route('fence', ['city' => $city->id]) }}">--}}
{{--                            <img class="product__item-img" src="images/product/pic-5.jpg" alt="img">--}}
{{--                            <span class="product__item-name">Заборы из профнастила</span>--}}
{{--                        </a>--}}
{{--                    </div>--}}
{{--                    <div class="product__item">--}}
{{--                        <a class="product__item-link" href="{{ route('fence', ['city' => $city->id]) }}">--}}
{{--                            <img class="product__item-img" src="images/product/pic-6.jpg" alt="img">--}}
{{--                            <span class="product__item-name">Металлический забор</span>--}}
{{--                        </a>--}}
{{--                    </div>--}}
{{--                    <div class="product__item product__item-info" style="grid-column: span 4;">--}}
{{--                        <div class="product__item-block">--}}
{{--                            <h2 class="product__item-title">Не определились с выбором?</h2>--}}
{{--                            <p class="product__item-text">Наши специалисты всегда готовы вас проконсультировать--}}
{{--                                и дать предварительный расчёт</p>--}}
{{--                        </div>--}}
{{--                        <button class="product__item-btn btn modal__form-link">Заказать звонок</button>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </section>--}}
        <section id="about" class="about">
            <div class="_container">
                <h2 class="about__title title">Давайте знакомиться</h2>
                <div class="about__inner">
                    <div class="about__info">
                        <p class="about__info-text">Меня зовут Владимир Баженов. Я являюсь основателем компании
                            с многолетним опытом по производсту ворот и заборов. Наш коллектив состоит из профессионалов
                            с опытом работы более 10 лет. Компания предлагает широкий выбор сварных и кованых ворот
                            и заборов, распашных ворот, откатных ворот.</p>
                        <p class="about__info-text">Наша компания имеет собственное производство, оснащённое современным
                            оборудованием, что позволяет производить ворота и заборы высокого качества по приемлемым
                            ценам. Мы также обеспечиваем гарантию на все наши изделия и предлагаем сервисное
                            обслуживание.</p>
                        <span class="about__info-copy"></span>
                        <div class="about__info-contacts">
                            <a class="about__info-phone" href="tel:+79506175400">8 (950) 617-54-00</a>
                            <div class="about__info-actions">
                            <a class="about__info-btn" href="https://wa.me/+79506175400" target="_blank">
                                <img src="images/whats.svg" alt="icon">
                                WhatsApp
                            </a>
                            @include('includes.max-link', ['variant' => 'about'])
                            </div>
                        </div>
                    </div>
                    <div class="about__box">
                        <img class="about__box-img" src="images/about/about-img.jpg" alt="author">
                        <div class="about__box-inner">
                            <span class="about__box-name">Владимир Баженов</span>
                            <span class="about__box-role">Основатель компании</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="projects" class="projects">
            <div class="_container">
                <h2 class="projects__title title">Выполненные проекты</h2>
                <div class="projects__buttons">
                    <button class="projects__buttons-btn projects__buttons-btn--active" type="button" data-button="tab-3">Заборы</button>
                </div>
                <div class="projects__items">
                    <div class="projects__item projects__item--active" id="tab-3">
                        <div class="projects__item-content">
                            <img class="projects__item-img modal__img-link" data-src="images/projects/zabor/projects-1.jpg" alt="Забор из профнастила">
                            <span class="projects__item-num">Забор из профнастила №1</span>
                        </div>
                        <div class="projects__item-content">
                            <img class="projects__item-img modal__img-link" data-src="images/projects/zabor/projects-2.jpg" alt="Забор из профнастила">
                            <span class="projects__item-num">Забор из профнастила №2</span>
                        </div>
                        <div class="projects__item-content">
                            <img class="projects__item-img modal__img-link" data-src="images/projects/zabor/projects-3.jpg" alt="Забор из профнастила">
                            <span class="projects__item-num">Забор из профнастила №3</span>
                        </div>
                        <div class="projects__item-content">
                            <img class="projects__item-img modal__img-link" data-src="images/projects/zabor/projects-4.jpg" alt="Металлический забор">
                            <span class="projects__item-num">Металлический забор №1</span>
                        </div>
                        <div class="projects__item-content">
                            <img class="projects__item-img modal__img-link" data-src="images/projects/zabor/projects-5.jpg" alt="Металлический забор">
                            <span class="projects__item-num">Металлический забор №2</span>
                        </div>
                        <div class="projects__item-content">
                            <img class="projects__item-img modal__img-link" data-src="images/projects/zabor/projects-6.jpg" alt="Металлический забор">
                            <span class="projects__item-num">Металлический забор №3</span>
                        </div>
                        <div class="projects__item-content">
                            <img class="projects__item-img modal__img-link" data-src="images/projects/zabor/projects-7.jpg" alt="Металлический забор">
                            <span class="projects__item-num">Металлический забор №4</span>
                        </div>
                        <div class="projects__item-content">
                            <img class="projects__item-img modal__img-link" data-src="images/projects/zabor/projects-8.jpg" alt="Металлический забор">
                            <span class="projects__item-num">Металлический забор №5</span>
                        </div>
                        <div class="projects__item-content">
                            <img class="projects__item-img modal__img-link" data-src="images/projects/zabor/projects-9.jpg" alt="Металлический забор">
                            <span class="projects__item-num">Металлический забор №6</span>
                        </div>
                        <div class="projects__item-content">
                            <img class="projects__item-img modal__img-link" data-src="images/projects/zabor/projects-10.jpg" alt="Кованый забор">
                            <span class="projects__item-num">Кованый забор №10</span>
                        </div>
                        <div class="projects__item-content">
                            <img class="projects__item-img modal__img-link" data-src="images/projects/zabor/projects-11.jpg" alt="Кованый забор">
                            <span class="projects__item-num">Кованый забор №1</span>
                        </div>
                        <div class="projects__item-content">
                            <img class="projects__item-img modal__img-link" data-src="images/projects/zabor/projects-12.jpg" alt="Кованый забор">
                            <span class="projects__item-num">Кованый забор №2</span>
                        </div>
                        <div class="projects__item-content">
                            <img class="projects__item-img modal__img-link" data-src="images/projects/zabor/projects-13.jpg" alt="Кованый забор">
                            <span class="projects__item-num">Кованый забор №3</span>
                        </div>
                        <div class="projects__item-content">
                            <img class="projects__item-img modal__img-link" data-src="images/projects/zabor/projects-14.jpg" alt="Кованый забор">
                            <span class="projects__item-num">Кованый забор №4</span>
                        </div>
                        <div class="projects__item-content">
                            <img class="projects__item-img modal__img-link" data-src="images/projects/zabor/projects-15.jpg" alt="Кованый забор">
                            <span class="projects__item-num">Кованый забор №5</span>
                        </div>
                        <div class="projects__item-content">
                            <img class="projects__item-img modal__img-link" data-src="images/projects/zabor/projects-16.jpg" alt="Кованый забор">
                            <span class="projects__item-num">Кованый забор №6</span>
                        </div>
                        <div class="projects__item-content">
                            <img class="projects__item-img modal__img-link" data-src="images/projects/zabor/projects-17.jpg" alt="Кованый забор">
                            <span class="projects__item-num">Кованый забор №7</span>
                        </div>
                        <div class="projects__item-content">
                            <img class="projects__item-img modal__img-link" data-src="images/projects/zabor/projects-18.jpg" alt="Кованый забор">
                            <span class="projects__item-num">Кованый забор №8</span>
                        </div>
                        <div class="projects__item-content">
                            <img class="projects__item-img modal__img-link" data-src="images/projects/zabor/projects-19.jpg" alt="Кованый забор">
                            <span class="projects__item-num">Кованый забор №9</span>
                        </div>
                        <div class="projects__item-content">
                            <img class="projects__item-img modal__img-link" data-src="images/projects/zabor/projects-20.jpg" alt="Кованый забор">
                            <span class="projects__item-num">Кованый забор №10</span>
                        </div>
                        <div class="projects__item-content">
                            <img class="projects__item-img modal__img-link" data-src="images/projects/zabor/projects-21.jpg" alt="Кованый забор">
                            <span class="projects__item-num">Кованый забор №11</span>
                        </div>
                        <div class="projects__item-content">
                            <img class="projects__item-img modal__img-link" data-src="images/projects/zabor/projects-22.jpg" alt="Кованый забор">
                            <span class="projects__item-num">Кованый забор №12</span>
                        </div>
                        <div class="projects__item-content">
                            <img class="projects__item-img modal__img-link" data-src="images/projects/zabor/projects-23.jpg" alt="Кованый забор">
                            <span class="projects__item-num">Кованый забор №13</span>
                        </div>
                        <div class="projects__item-content">
                            <img class="projects__item-img modal__img-link" data-src="images/projects/zabor/projects-24.jpg" alt="Кованый забор">
                            <span class="projects__item-num">Кованый забор №14</span>
                        </div>
                        <div class="projects__item-content">
                            <img class="projects__item-img modal__img-link" data-src="images/projects/zabor/projects-25.jpg" alt="Кованый забор">
                            <span class="projects__item-num">Кованый забор №15</span>
                        </div>
                        <div class="projects__item-content">
                            <img class="projects__item-img modal__img-link" data-src="images/projects/zabor/projects-26.jpg" alt="Кованый забор">
                            <span class="projects__item-num">Кованый забор №16</span>
                        </div>
                        <div class="projects__item-content">
                            <img class="projects__item-img modal__img-link" data-src="images/projects/zabor/projects-27.jpg" alt="Кованый забор">
                            <span class="projects__item-num">Кованый забор №17</span>
                        </div>
                        <div class="projects__item-content">
                            <img class="projects__item-img modal__img-link" data-src="images/projects/zabor/projects-28.jpg" alt="Кованый забор">
                            <span class="projects__item-num">Кованый забор №18</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="colors">
            <div class="_container">
                <h2 class="colors__title title">Популярные цвета, окраски заборов и ворот </h2>
                <ul class="colors__list">
                    <li class="colors__list-item">
                        <img class="colors__list-pic" src="images/colors/black.jpg" alt="color">
                        <span class="colors__list-color">Черный</span>
                    </li>
                    <li class="colors__list-item">
                        <img class="colors__list-pic" src="images/colors/brown.jpg" alt="color">
                        <span class="colors__list-color">Коричневый</span>
                    </li>
                    <li class="colors__list-item">
                        <img class="colors__list-pic" src="images/colors/light-brown.jpg" alt="color">
                        <span class="colors__list-color">Светло-коричневый</span>
                    </li>
                    <li class="colors__list-item">
                        <img class="colors__list-pic" src="images/colors/grey.jpg" alt="color">
                        <span class="colors__list-color">Серый</span>
                    </li>
                    <li class="colors__list-item">
                        <img class="colors__list-pic" src="images/colors/silver-gray.jpg" alt="color">
                        <span class="colors__list-color">Серебристо-серый</span>
                    </li>
                </ul>
            </div>
        </section>
        <section id="works" class="gallery">
            <div class="_container">
                <h2 class="gallery__title title">Галлерея видео с нашими работами</h2>
                <div class="gallery__content">
                    <div class="gallery__items" data-gallery>
                        <a class="gallery__item-link" data-lg-size="1280-720" data-poster="images/gallery/gallery-1.jpg"
                           href="https://youtu.be/7ijPeZKj2JA">
                            <img class="gallery__item-img" data-src="images/gallery/gallery-1.jpg" alt="видео1">
                        </a>
                        <a class="gallery__item-link" data-lg-size="1280-720" data-poster="images/gallery/gallery-4.jpg"
                           href="https://youtu.be/JDhFuvS6GA0">
                            <img class="gallery__item-img" data-src="images/gallery/gallery-4.jpg" alt="видео2">
                        </a>
                        <a class="gallery__item-link" data-lg-size="1280-720" data-poster="images/gallery/gallery-3.jpg"
                           href="https://youtu.be/Xo5Xx0zX1vE">
                            <img class="gallery__item-img" data-src="images/gallery/gallery-3.jpg" alt="видео3">
                        </a>
                        <a class="gallery__item-link" data-lg-size="1280-720" data-poster="images/gallery/gallery-2.jpg"
                           href="https://youtu.be/RvnxWqkSZSw">
                            <img class="gallery__item-img" data-src="images/gallery/gallery-2.jpg" alt="видео4">
                        </a>
                        <a class="gallery__item-link" data-lg-size="1280-720" data-poster="images/gallery/gallery-5.jpg"
                           href="https://youtu.be/Yk1XRcyZGzs">
                            <img class="gallery__item-img" data-src="images/gallery/gallery-5.jpg" alt="видео5">
                        </a>
                        <a class="gallery__item-link" data-lg-size="1280-720" data-poster="images/gallery/gallery-6.jpg"
                           href="https://youtu.be/xOLZUWqKob0">
                            <img class="gallery__item-img" data-src="images/gallery/gallery-6.jpg" alt="видео6">
                        </a>
                        <a class="gallery__item-link" data-lg-size="1280-720" data-poster="images/gallery/gallery-7.jpg"
                           href="https://youtu.be/7bVdGBlM564">
                            <img class="gallery__item-img" data-src="images/gallery/gallery-7.jpg" alt="видео7">
                        </a>
                        <a class="gallery__item-link" data-lg-size="1280-720" data-poster="images/gallery/gallery-8.jpg"
                           href="https://youtu.be/MKmzbdqgWe4">
                            <img class="gallery__item-img" data-src="images/gallery/gallery-8.jpg" alt="видео8">
                        </a>
                    </div>
                </div>
            </div>
        </section>
        <section id="reviews" class="review">
            <div class="_container">
                <h2 class="review__title title">Отзыв от Сергея</h2>
                <div class="review__video" data-gallery>
                    <a class="review__video-link" data-lg-size="1280-720" data-poster="images/gallery/review-poster.jpg"
                       href="https://youtu.be/EZHd3igIBLc">
                        <img class="review__video-img" data-src="images/gallery/review-poster.jpg" alt="Отзыв">
                    </a>
                </div>
            </div>
        </section>
        <section class="scheme">
            <div class="_container">
                <h2 class="scheme__title title">Схема работы</h2>
                <ol class="scheme__cards">
                    <li class="scheme__card">
                        <p class="scheme__card-text">Звонок, консультация со специалистом или напишите нам WhatsApp</p>
                    </li>
                    <li class="scheme__card">
                        <p class="scheme__card-text">Расчет стоимости <br> по фото или вашим размерам</p>
                    </li>
                    <li class="scheme__card">
                        <p class="scheme__card-text">Вызов замерщика и заключаем договор</p>
                    </li>
                    <li class="scheme__card">
                        <p class="scheme__card-text">Изготовление забора или ворот</p>
                    </li>
                    <li class="scheme__card">
                        <p class="scheme__card-text">Доставка и монтаж</p>
                    </li>
                    <li class="scheme__card">
                        <p class="scheme__card-text">Подписываем акт выполненных работ</p>
                    </li>
                </ol>
            </div>
        </section>
        <section id="contacts" class="request">
            <div class="_container">
                <div class="request__inner" style="background-image: url('images/request-bg.jpg');">
                    <div class="request__info">
                        <h3 class="request__info-title">Оставьте заявку на бесплатную консультацию <span>и предварительный расчет</span>
                        </h3>
                        <span class="request__info-desc">Или напишите нам на WhatsApp</span>
                        <div class="request__info-actions">
                        <a class="request__info-btn" href="https://wa.me/+79506175400" target="_blank">
                            <img class="request__info-icon" src="images/whats.svg" alt="whatsapp">
                            WhatsApp
                        </a>
                        @include('includes.max-link', ['variant' => 'request'])
                        </div>
                    </div>
                    <div class="request__form">
                        <form class="request__form-block form" action="{{ route('send') }}" method="post">
                            @csrf
                            <input type="text" hidden name="city_id" value="{{ $city->id }}">

                            <input class="form__input" type="text" name="name" autocomplete="off" required
                                   placeholder="Имя">
                            <input class="form__input" data-mask type="tel" name="phone" autocomplete="off" required
                                   placeholder="+ 7 (999)-999-99-99">
                            <label class="form__label">
                                <input class="form__checkbox" type="checkbox" required name="check"
                                       value="Даю согласие">
                                <span class="form__checkbox-style"></span>
                                Даю согласие на обработку персональных данных
                            </label>
                            <button class="form__btn btn open-modal" type="submit">Заказать звонок</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>


        <section class="modal modal-city" style="background-color: rgba(128, 128, 128, 0.5);">
            <div class="_container">
                <div class="modal__inner">
                    <p class="modal__text" style="margin-bottom: 2rem;">Выберите ваш регион</p>
                    <div id="geolocation_select">
                        <input id="geolocation_value" type="hidden" name="">
                        <div class="select__head open">Выберите</div>
                        <div class="select__list">
                            @foreach($cities as $cityg)
                                <li class="select__item" data-city-id="{{ $cityg->id }}">{{ $cityg->name }}</li>
                            @endforeach
                        </div>
                    </div>
                    <button class="modal__btn btn" id="modal__btn-city" type="button" >
                        <img class="modal__btn-icon" src="images/modal-arrow.svg" alt="arrow">
                        Выбрать
                    </button>
                </div>
            </div>
        </section>

        <section class="modal modal-form" style="background-color: rgba(128, 128, 128, 0.5);">
            <div class="_container">
                <div class="modal__inner">
                    {{--                    <button class="modal__btn">--}}
                    {{--                    </button>--}}
                    <p class="modal__text" style="margin-bottom: 2rem;">Позвонить нам бесплатно</p>
                    <form class="request__form-block form" action="{{ route('send') }}" method="post">
                        @csrf
                        <input type="text" hidden name="city_id" value="{{ $city->id }}">

                        <input class="form__input" type="text" name="name" autocomplete="off" required="" placeholder="Имя">
                        <input class="form__input" data-mask="" type="tel" name="phone" autocomplete="off" required="" placeholder="+ 7 (999)-999-99-99">
                        <label class="form__label">
                            <input class="form__checkbox" type="checkbox" required="" name="check" value="Даю согласие">
                            <span class="form__checkbox-style"></span>
                            Даю согласие на обработку персональных данных
                        </label>
                        <button class="form__btn btn open-modal" type="submit">Отправить</button>
                    </form>
                </div>
            </div>
        </section>

        <section class="modal modal-img" style="background-color: rgba(128, 128, 128, 0.5);">
            <div class="_container">
                <div class="modal__inner modal-img__section">
                    <img src="" class="imagepreview" alt="">
                    {{--                    <form class="request__form-block form" action="{{ route('send') }}" method="post">--}}
                    {{--                        @csrf--}}
                    {{--                        <input type="text" hidden name="city_id" value="{{ $city->id }}">--}}

                    {{--                        <input class="form__input" type="text" name="name" autocomplete="off" required="" placeholder="Имя">--}}
                    {{--                        <input class="form__input" data-mask="" type="tel" name="phone" autocomplete="off" required="" placeholder="+ 7 (999)-999-99-99">--}}
                    {{--                        <label class="form__label">--}}
                    {{--                            <input class="form__checkbox" type="checkbox" required="" name="check" value="Даю согласие">--}}
                    {{--                            <span class="form__checkbox-style"></span>--}}
                    {{--                            Даю согласие на обработку персональных данных--}}
                    {{--                        </label>--}}
                    {{--                        <button class="form__btn btn open-modal" type="submit">Отправить</button>--}}
                    {{--                    </form>--}}
                </div>
            </div>
        </section>
    </main>
@endsection
