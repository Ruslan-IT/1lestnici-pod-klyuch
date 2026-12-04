@extends('layouts.fire')
<style>
    .block__info__price{
        color: red;
        font-weight: bold;
    }
    .gallery__items iframe {
        width: 100%;
        min-height: 300px;
    }
    .whatsappIcon {
        left: -35px!important;
    }

    .product__item-name {
        display: flex;
        position: relative !important;
        width: 100% !important;
        max-width: 100% !important;
        padding: 15px 15px 25px 15px !important;
        bottom: -1rem !important;
        left: 0rem !important;
    }

    .product__items.block__stupeni{
        grid-template-columns: repeat(2, 1fr)!important;

    }
    .product__item-img {
        width: 100%!important;
    }

    button:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .full-view {
        object-position: 0 -125px;
    }

    .hero {
        background-position: center 98%!important;
    }


</style>

@section('content')
    <main class="main">
        <section class="hero" style="background-image: url('/images/bg3.jpg');">
            <div class="_container">
                <div class="hero__inner">
                    <div class="hero__headers">
                        <h1 class="hero__headers-title">Пожарные лестницы </h1>

                        <h2 class="hero__headers-subtitle">на заказ в {{ $city->nominative_name }}</h2>


                    </div>
                    <div class="hero__form">
                        <h4 class="hero__form-title">Бесплатная консультация специалиста
                            <span>и предварительный расчёт</span></h4>
                        <form class="hero__form-block form" action="{{ route('send') }}" method="post">
                            @csrf
                            <span class="form__desc">Оставьте ваш номер:</span>
                            <input type="text" hidden name="city_id" value="{{ $city->id }}">
                            <input class="form__input"
                                   data-mask1 type="tel"
                                   name="phone"
                                   autocomplete="off"
                                   required

                                   placeholder="8 (999)-999-99-99">
                            <label class="form__label">
                                <input class="form__checkbox" type="checkbox" required name="check"
                                       value="Даю согласие">
                                <span class="form__checkbox-style"></span>
                                Даю согласие на обработку персональных данных
                            </label>
                            <button class="form__btn btn open-modal" data-name="Главная форма" type="submit">Получить консультацию</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
        <div class="info">
            <div class="_container">
                <ul class="info__list">
                    <li class="info__list-item">
                        <img  loading="lazy"   class="info__list-icon" src="images/info/info-1.svg" alt="icon">
                        <p class="info__list-text">Собственное производство
                             </p>
                    </li>
                    <li class="info__list-item">
                         <img  loading="lazy"   class="info__list-icon" src="images/info/info-2.svg" alt="icon">
                        <p class="info__list-text"> Узнать стоимость лестницы Сделаем пожарную лестницу любой
                            сложности под ключ;</p>
                    </li>
                    <li class="info__list-item">
                         <img  loading="lazy"   class="info__list-icon" src="images/info/info-3.svg" alt="icon">
                        <p class="info__list-text">Узнать стоимость пожарной лестницы. Примеры работ на сайте.
                            Выезд инженера. Звоните!</p>
                    </li>
                </ul>
            </div>
        </div>

        <section id="about" class="about">
            <div class="_container">
                <h2 class="about__title title">Давайте знакомиться</h2>
                <div class="about__inner">
                    <div class="about__info">
                        <p class="about__info-text">
                            Меня зовут Владимир Баженов, я являюсь основателем компании «Лестницы-под-ключ МТ».
                            За 10 лет работы мы научились делать пожарные лестницы под ключ на качественном и достойном уровне.
                        </p>
                        <p class="about__info-text">
                            Благодаря собственному производству полного цикла я даю
                            Вам личную гарантию исполнения коротких сроков изготовления лестниц на заказ.
                        </p>
                        <span class="about__info-copy"></span>
                        <div class="about__info-contacts">
                            <a class="about__info-phone" href="tel:+79506175400">8 (950) 617-54-00</a>
                            <div class="about__info-actions">
                            <a class="about__info-btn" href="https://t.me/+79506175400" target="_blank">
                               <img  loading="lazy"   class="request__info-icon" src="images/tg.svg" alt="whatsapp" style="width: 20%;">
                            Telegram
                            </a>
                            @include('includes.max-link', ['variant' => 'about'])
                            </div>
                        </div>
                    </div>
                    <div class="about__box">
                        <img loading="lazy"   class="about__box-img" src="images/mu.jpg" alt="author">
                        <div class="about__box-inner">
                            <span class="about__box-name">Владимир Баженов</span>
                            <span class="about__box-role">Основатель компании</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="" class="product">
            <div class="_container">
                <h2 class="product__title title">Лестницы бывают</h2>
                <div class="product__items">

                    <div class="product__item">
                        <a class="product__item-link" href="#block1">
                            <img loading="lazy" class="product__item-img" src="/images/fire/1.jpg" alt="Пожарные лестницы маршевые">
                            <span class="product__item-name">От 200 000 р. Один этаж. <br> Пожарные лестницы маршевые</span><br>

                        </a>
                    </div>

                    <div class="product__item">
                        <a class="product__item-link" href="#block2">
                            <img loading="lazy" class="product__item-img" src="/images/fire/2.jpg" alt="Вертикальные пожарные лестницы">
                            <span class="product__item-name">От 150 000 р. <br> Вертикальные пожарные лестницы</span>
                        </a>
                    </div>

                    <div class="product__item">
                        <a class="product__item-link" href="#block3">
                            <img loading="lazy" class="product__item-img" src="/images/fire/3.jpg" alt="Лестницы промышленные ">
                            <span class="product__item-name">От 200 000 р. <br> Лестницы промышленные <br> Лестницы для производства <br> Лестницы технологические</span>
                        </a>
                    </div>

                    <div class="product__item product__item-info">
                        <div class="product__item-block">
                            <h2 class="product__item-title">Не&nbsp;определились с&nbsp;выбором?</h2>
                            <p class="product__item-text">Наши специалисты всегда готовы вас&nbsp;проконсультировать
                                и&nbsp;дать предварительный расчёт</p>
                        </div>
                        <button data-name="Не определились с выбором?" class="product__item-btn btn modal__form-link">Заказать звонок</button>
                    </div>
                </div>
            </div>
        </section>

        <section  class="product">
            <div class="_container">
                <h2 class="product__title title">Ступени бывают </h2>
                <div class="product__items block__stupeni">

                    <div class="product__item">
                        <a class="product__item-link" href="#block1">
                            <img loading="lazy" class="product__item-img" src="images/fire/stupeni/l1.jpg" alt="Пожарные лестницы маршевые">
                            <span class="product__item-name">Ступени из ПВЛ листа</span><br>

                        </a>
                    </div>

                    <div class="product__item">
                        <a class="product__item-link" href="#block2">
                            <img loading="lazy" class="product__item-img" src="images/fire/stupeni/l2.jpg" alt="Вертикальные пожарные лестницы">
                            <span class="product__item-name"> Готовые оцинкованные ступени</span>
                        </a>
                    </div>

                    <div class="product__item">
                        <a class="product__item-link" href="#block3">
                            <img loading="lazy" class="product__item-img" src="images/fire/stupeni/l3.jpg" alt="Лестницы промышленные ">
                            <span class="product__item-name">Ступени из рифленого листа <br> (черный металлопрокат)</span>
                        </a>
                    </div>


                    <div class="product__item">
                        <a class="product__item-link" href="#block3">
                            <img loading="lazy" class="product__item-img" src="images/fire/stupeni/l4.jpg" alt="Лестницы промышленные ">
                            <span class="product__item-name">Ступени из рифленого листа <br> (алюминиевые, из нержавейки)</span>
                        </a>
                    </div>



                    <div class="product__item product__item-info">
                        <div class="product__item-block">
                            <h2 class="product__item-title">Не&nbsp;определились с&nbsp;выбором?</h2>
                            <p class="product__item-text">Наши специалисты всегда готовы вас&nbsp;проконсультировать
                                и&nbsp;дать предварительный расчёт</p>
                        </div>
                        <button data-name="Ступени бывают Не определились с выбором? " class="product__item-btn btn modal__form-link">Заказать звонок</button>
                    </div>


                </div>
            </div>
        </section>

        <section id="block1" class="blocks"  >
            <div class="_container">
                <h2 class="about__title title">Проектирование лестниц</h2>
                <div class="block5">
                    <div class="leftBlock5">
                        <div class="slider-win">
                            <a href="images/uploads/proeject/1.jpg" data-fancybox="gal5"><img loading="lazy" decoding="async" src="images/uploads/proeject/1.jpg" /></a>
                            <a href="images/uploads/proeject/2.jpg" data-fancybox="gal5"><img loading="lazy" decoding="async" src="images/uploads/proeject/2.jpg" /></a>
                            <a href="images/uploads/proeject/3.jpg" data-fancybox="gal5"><img loading="lazy" decoding="async" src="images/uploads/proeject/3.jpg" /></a>
                            <a href="images/uploads/proeject/4.jpg" data-fancybox="gal5"><img loading="lazy" decoding="async" src="images/uploads/proeject/4.jpg" /></a>

                        </div>
                        <div class="slider-controll">
                            <img loading="lazy" decoding="async" src="images/uploads/proeject/1.jpg" alt="">
                            <img loading="lazy" decoding="async" src="images/uploads/proeject/2.jpg" alt="">
                            <img loading="lazy" decoding="async" src="images/uploads/proeject/3.jpg" alt="">
                            <img loading="lazy" decoding="async" src="images/uploads/proeject/4.jpg" alt="">

                        </div>
                    </div>

                    <div class="rightBlock">
                        <div class="product__item product__item-info">
                            <div class="product__item-block">
                                <h2 class="product__item-title">Прежде чем изготавливать пожарную лестницу нужно сделать проект(чертеж)</h2>
                                <p class="product__item-text">Наши специалисты всегда готовы вас проконсультировать
                                    и дать предварительный расчёт</p>
                            </div>

                            <div class="block__info">
                                <div class="block__info__text">Проект лестницы</div>
                                <div class="block__info__price">от 30 000 руб.</div>
                            </div>
                            <div class="block__info__text">Стоимость зависит от количества ступеней, ширины и длины. Ограждения от заполнения и количества метров.</div>
                            <button  data-name="Узнать стоимость проекта лестницы" class="product__item-btn btn modal__form-link">Узнать стоимость проекта лестницы</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="catalog"  class="blocks"  >
            <div class="_container">
                <h2 class="about__title title">Каталог пожарных лестниц </h2>

                <div class="catalog__featured__grid">

                    <?php
                        $class='full-view';

                    ?>

                    @include('block.catalogFire')

                </div>

            </div>
        </section>

        <section id="works" class="gallery">
            <div class="_container">
                <h2 class="gallery__title title">Галлерея видео с нашими работами</h2>
                <div class="gallery__content">
                    <div class="gallery__items" data-gallery="">
                        <iframe loading="lazy" src="https://rutube.ru/play/embed/0522f6e3e4126f9edb42dbe48b877266/" frameborder="0" allow="clipboard-write; autoplay" webkitallowfullscreen="" mozallowfullscreen="" allowfullscreen="" data-lg-id="7079c9c8-7fc5-4133-825a-b94b1d2df9f2">

                        </iframe>

                        <iframe loading="lazy" src="https://rutube.ru/play/embed/be0344817582d9df3133bef5f228346c/" frameborder="0" allow="clipboard-write;autoplay" webkitallowfullscreen="" mozallowfullscreen="" allowfullscreen="" data-lg-id="40b21d4e-23d1-49e5-a152-a787f3f822c0"></iframe>
                        <iframe loading="lazy" src="https://rutube.ru/play/embed/99815f2ecadf02ee96849226f31867ff/" frameborder="0" allow="clipboard-write; autoplay" webkitallowfullscreen="" mozallowfullscreen="" allowfullscreen="" data-lg-id="275a942a-dfa3-4f31-949b-f76b1a09b7d1"></iframe>
                        <iframe loading="lazy" src="https://rutube.ru/play/embed/a622129327ec2be72b7bfbfb6e965bbe/" frameborder="0" allow="clipboard-write; autoplay" webkitallowfullscreen="" mozallowfullscreen="" allowfullscreen="" data-lg-id="0ecaedff-1f0c-421f-86a8-bb52fa648c4b"></iframe>

                        <iframe loading="lazy" src="https://rutube.ru/play/embed/86843b30bbe5ba99140064cf8d9534f4/" frameborder="0" allow="clipboard-write; autoplay" webkitallowfullscreen="" mozallowfullscreen="" allowfullscreen="" data-lg-id="e4c53bcc-d861-4da3-be91-23387e4f3b07"></iframe>

                        <iframe loading="lazy"   src="https://rutube.ru/play/embed/8e3a361a017623f85ed39912832b573f/"
                                style="border: none;" allow="clipboard-write; autoplay" webkitAllowFullScreen mozallowfullscreen allowFullScreen>

                        </iframe>

                        <iframe loading="lazy"   src="https://rutube.ru/play/embed/9ff2c65c0d2b003e14a3ce85c29daad4/"
                                style="border: none;" allow="clipboard-write; autoplay" webkitAllowFullScreen mozallowfullscreen allowFullScreen>

                        </iframe>




                    </div>
                </div>
            </div>
        </section>


        <section class="scheme">
            <div class="_container">
                <h2 class="scheme__title title">Как заказать изготовление лестницы?</h2>
                <ol class="scheme__cards">
                    <li class="scheme__card">
                        <p class="scheme__card-text">Звонок, консультация со специалистом или напишите нам Telegram</p>
                    </li>
                    <li class="scheme__card">
                        <p class="scheme__card-text">Расчет стоимости <br> по фото или вашим размерам</p>
                    </li>
                    <li class="scheme__card">
                        <p class="scheme__card-text">Вызов замерщика и заключаем договор</p>
                    </li>
                    <li class="scheme__card">
                        <p class="scheme__card-text">Изготовление лестницы</p>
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
                <div class="request__inner" style="background-image: url('images/fire_footer.jpg');">
                    <div class="request__info">
                        <h3 class="request__info-title">Оставьте заявку на бесплатную консультацию <span>и предварительный расчет</span>
                        </h3>
                        <span class="request__info-desc">Или напишите нам на Telegram</span>
                        <div class="request__info-actions">
                        <a class="request__info-btn" href="https://t.me/+79506175400" target="_blank">
                            <img  loading="lazy"   class="request__info-icon" src="images/tg.svg" alt="whatsapp" style="width: 20%;">
                            Telegram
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
                            <button  data-name="Нижняя форма" class="form__btn btn open-modal" type="submit">Заказать звонок</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
        {{--        <section class="modal" style="background-image: url('images/modal-bg.jpg');">--}}
        {{--            <div class="_container">--}}
        {{--                <div class="modal__inner">--}}
        {{--                    <img  loading="lazy"   class="modal__img" src="images/modal-logo.svg" alt="img">--}}
        {{--                    <h2 class="modal__title">Спасибо за заявку!</h2>--}}
        {{--                    <p class="modal__text">Мы свяжемся с вами в течение 30 минут</p>--}}
        {{--                    <button class="modal__btn btn" type="button">--}}
        {{--                        <img  loading="lazy"   class="modal__btn-icon" src="images/modal-arrow.svg" alt="arrow">--}}
        {{--                        На главную--}}
        {{--                    </button>--}}
        {{--                </div>--}}
        {{--            </div>--}}
        {{--        </section>--}}

        <section class="modal modal-city" style="background-color: rgba(128, 128, 128, 0.5);">
            <div class="_container">
                <div class="modal__inner">
                    <p class="modal__text" style="margin-bottom: 2rem;">Выберите ваш регион</p>
                    <div id="geolocation_select">
                        <input id="geolocation_value" type="hidden" name="">
                        <div class="select__head open">Выберите</div>
                        <div class="select__list">
                           {{-- @dd($cities)--}}
                            @foreach($cities as $cityg)
                                <li class="select__item" data-city-id="{{ $cityg->id }}">{{ $cityg->name }}</li>
                            @endforeach
                        </div>
                    </div>
                    <button class="modal__btn btn" id="modal__btn-city" type="button" >
                        <img  loading="lazy"   class="modal__btn-icon" src="images/modal-arrow.svg" alt="arrow">
                        Выбрать
                    </button>
                </div>
            </div>
        </section>



        <section class="modal modal-img" style="background-color: rgba(128, 128, 128, 0.5);">
            <div class="_container">
                <div class="modal__inner modal-img__section">
                    <img  loading="lazy"   src="" class="imagepreview" alt="">
                    {{--                    <form class="request__form-block form" action="https://lestnici-pod-klyuch.ru/send" method="post">--}}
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



<script>
    document.addEventListener("DOMContentLoaded", function () {

        document.querySelectorAll('form').forEach(function(form) {

            let phoneInput = form.querySelector('[data-mask1]');
            let submitBtn  = form.querySelector('button[type="submit"]');

            if (!phoneInput || !submitBtn) return;

            submitBtn.disabled = true;

            let mask = IMask(phoneInput, {
                mask: '8 (000)-000-00-00',
                lazy: false
            });

            mask.on("complete", function () {
                submitBtn.disabled = false;
            });

            mask.on("accept", function () {
                if (!mask.masked.isComplete) {
                    submitBtn.disabled = true;
                }
            });

        });

    });

</script>


