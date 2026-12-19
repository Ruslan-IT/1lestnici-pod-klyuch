@extends('layouts.perila')

@section('content')
    <main class="main">
        <section class="hero hero--perila" style="background-image: url('{{ asset(\App\Support\PerilaCatalog::optimized('images/perila/page/hero.jpg', 'large')) }}');">
            <div class="_container">
                <div class="hero__inner">
                    <div class="hero__headers">
                        <h1 class="hero__headers-title">Ограждения перила</h1>
                        <h2 class="hero__headers-subtitle">на&nbsp;заказ в&nbsp;{{ $city->nominative_name }}</h2>
                        <p class="hero__headers-subtitle-p"><br>


                            <br>От 15 000р. м.кв. <br>
                            Минимальная заявка от 70 000  р.</p>
                    </div>
                    <div class="hero__form">
                        <h4 class="hero__form-title">Бесплатная консультация специалиста
                            <span>и&nbsp;предварительный расчёт</span></h4>
                        <form class="hero__form-block form" action="{{ route('send') }}" method="post">
                            @csrf
                            <span class="form__desc">Оставьте ваш&nbsp;номер:</span>
                            <input type="text" hidden name="city_id" value="{{ $city->id }}">
                            <input class="form__input" data-mask11 type="tel" name="phone" autocomplete="off" required
                                   placeholder="8(999)-999-99-99">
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
                        <img loading="lazy" class="info__list-icon" src="{{ asset('images/info/info-1.svg') }}" alt="">
                        <p class="info__list-text">Собственное производство: ограждения и сварочная мастерская;</p>
                    </li>
                    <li class="info__list-item">
                        <img loading="lazy" class="info__list-icon" src="{{ asset('images/info/info-2.svg') }}" alt="">
                        <p class="info__list-text">Сделаем ограждение (перила) любой сложности под ключ;</p>
                    </li>
                    <li class="info__list-item">
                        <img loading="lazy" class="info__list-icon" src="{{ asset('images/info/info-3.svg') }}" alt="">
                        <p class="info__list-text">Примеры работ на сайте. Выезд инженера. Звоните!</p>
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
                            За 10 лет работы мы научились делать ограждения (перила)
                            под ключ на качественном и достойном уровне.
                        </p>
                        <p class="about__info-text">
                            Благодаря собственному производству полного цикла я даю
                            Вам личную гарантию исполнения коротких сроков изготовления ограждения на заказ.
                        </p>
                        <span class="about__info-copy"></span>
                        <div class="about__info-contacts">
                            <a class="about__info-phone" href="tel:+79506175400">8 (950) 617-54-00</a>
                            <div class="about__info-actions">
                                <a class="about__info-btn" href="https://t.me/+79506175400" target="_blank">
                                    <img loading="lazy" class="request__info-icon" src="{{ asset('images/tg.svg') }}" alt="" style="width: 20%;">
                                    Telegram
                                </a>
                                @include('includes.max-link', ['variant' => 'about'])
                            </div>
                        </div>
                    </div>
                    <div class="about__box">
                        @include('includes.perila-photo', [
                            'src' => asset(\App\Support\PerilaCatalog::optimized('images/perila/page/about.jpg', 'card')),
                            'alt' => 'Владимир Баженов',
                            'class' => 'about__box-img',
                        ])
                        <div class="about__box-inner">
                            <span class="about__box-name">Владимир Баженов</span>
                            <span class="about__box-role">Основатель компании</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="perila-types" aria-label="Виды перил">
            <div class="_container">
                <h2 class="perila-types__title title">Виды перил</h2>
                <div class="perila-types__grid">
                    @foreach ($perilaTypes as $type)
                        <div class="perila-types__item">
                            <a class="perila-types__link" href="#{{ $type['anchor'] }}">
                                <span class="perila-types__frame">
                                    @include('includes.perila-photo', [
                                        'src' => asset(\App\Support\PerilaCatalog::optimized('images/perila/types/' . $type['image'], 'card')),
                                        'alt' => $type['title'],
                                    ])
                                </span>
                                <span class="perila-types__name">{{ $type['title'] }}</span>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="perila-videos" aria-label="Видеоотзывы от заказчиков">
            <div class="_container">
                <h2 class="perila-videos__title title">Видеоотзывы от заказчиков</h2>
                <div class="perila-videos__grid">
                    @foreach ($perilaReviews as $review)
                        @php
                            $embed = \App\Support\PerilaCatalog::rutubeEmbed($review['url']);
                            $poster = \App\Support\PerilaCatalog::rutubePoster($review['url']);
                            $playSrc = $embed ? $embed . (str_contains($embed, '?') ? '&' : '?') . 'autoplay=true' : null;
                        @endphp
                        <div class="perila-videos__item">
                            <div class="perila-videos__frame">
                                @if ($playSrc)
                                    <button class="perila-videos__play" type="button"
                                            data-embed="{{ $playSrc }}"
                                            data-title="{{ $review['title'] }}"
                                            aria-label="Смотреть: {{ $review['title'] }}">
                                        @if ($poster)
                                            <img class="perila-videos__poster" src="{{ asset($poster) }}"
                                                 alt="{{ $review['title'] }}" width="640" height="360"
                                                 loading="lazy" decoding="async">
                                        @endif
                                        <span class="perila-videos__play-icon" aria-hidden="true"></span>
                                    </button>
                                @endif
                            </div>
                            <p class="perila-videos__caption">{{ $review['title'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="perila-videos" aria-label="Видео монтажей с ограждениями">
            <div class="_container">
                <h2 class="perila-videos__title title">Видео монтажей с ограждениями вживую</h2>
                <div class="perila-videos__grid">
                    @foreach ($perilaMontage as $index => $montageUrl)
                        @php
                            $embed = \App\Support\PerilaCatalog::rutubeEmbed($montageUrl);
                            $poster = \App\Support\PerilaCatalog::rutubePoster($montageUrl);
                            $playSrc = $embed ? $embed . (str_contains($embed, '?') ? '&' : '?') . 'autoplay=true' : null;
                            $montageTitle = 'Видео монтажа ' . ($index + 1);
                        @endphp
                        <div class="perila-videos__item">
                            <div class="perila-videos__frame">
                                @if ($playSrc)
                                    <button class="perila-videos__play" type="button"
                                            data-embed="{{ $playSrc }}"
                                            data-title="{{ $montageTitle }}"
                                            aria-label="Смотреть: {{ $montageTitle }}">
                                        @if ($poster)
                                            <img class="perila-videos__poster" src="{{ asset($poster) }}"
                                                 alt="{{ $montageTitle }}" width="640" height="360"
                                                 loading="lazy" decoding="async">
                                        @endif
                                        <span class="perila-videos__play-icon" aria-hidden="true"></span>
                                    </button>
                                @endif
                            </div>
                            <p class="perila-videos__caption">{{ $montageTitle }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="perila-catalog" aria-label="Каталог ограждений и перил">
            <div class="_container">
                @foreach ($perilaSections as $section)
                    <div class="perila-catalog__section" id="{{ $section['id'] }}">
                        <h2 class="perila-catalog__title title">{{ $section['title'] }}</h2>
                        <div class="perila-catalog__grid">
                            @foreach ($section['products'] as $productId)
                                @php
                                    $product = $perilaProducts[$productId] ?? null;
                                    $image = \App\Support\PerilaCatalog::catalogImage($productId);
                                @endphp
                                @if ($product && $image)
                                    <figure class="perila-card">
                                        <a class="perila-card__link" href="{{ route('perila.item', ['id' => $productId, 'city' => $city->id]) }}">
                                            <span class="perila-card__frame">
                                                @include('includes.perila-photo', [
                                                    'src' => asset(\App\Support\PerilaCatalog::optimized($image, 'card')),
                                                    'alt' => $product['title'],
                                                ])
                                            </span>
                                            <figcaption>
                                                <div class="perila-card__title">{{ $product['title'] }}</div>
                                                <p class="perila-card__price">{{ $product['price'] }}</p>
                                            </figcaption>
                                        </a>
                                    </figure>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endforeach
                <div id="home-railings" aria-hidden="true"></div>
            </div>
        </section>

        <section class="scheme">
            <div class="_container">
                <h2 class="scheme__title title">Как заказать ограждение (перила)</h2>
                <ol class="scheme__cards">
                    <li class="scheme__card">
                        <p class="scheme__card-text">Звонок, консультация со специалистом или&nbsp;напишите нам&nbsp;MAX, Telegram</p>
                    </li>
                    <li class="scheme__card">
                        <p class="scheme__card-text">Расчет стоимости по фото или&nbsp;вашим размерам, проект если есть</p>
                    </li>
                    <li class="scheme__card">
                        <p class="scheme__card-text">Вызов замерщика и заключаем договор</p>
                    </li>
                    <li class="scheme__card">
                        <p class="scheme__card-text">Изготовление ограждения</p>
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

        <section id="contacts" class="request request--perila">
            <div class="_container">
                <div class="request__inner" style="background-image: url('{{ asset(\App\Support\PerilaCatalog::optimized('images/perila/page/request.jpg', 'large')) }}');">
                    <div class="request__info">
                        <h3 class="request__info-title">Оставьте заявку на бесплатную консультацию <span>и предварительный расчет</span></h3>
                        <span class="request__info-desc">Или напишите нам на Telegram</span>
                        <div class="request__info-actions">
                            <a class="request__info-btn" href="https://t.me/+79506175400" target="_blank">
                                <img loading="lazy" class="request__info-icon" src="{{ asset('images/tg.svg') }}" alt="" style="width: 20%;">
                                Telegram
                            </a>
                            @include('includes.max-link', ['variant' => 'request'])
                        </div>
                    </div>
                    <div class="request__form">
                        <form class="request__form-block form" action="{{ route('send') }}" method="post">
                            @csrf
                            <input type="text" hidden name="city_id" value="{{ $city->id }}">
                            <input class="form__input" type="text" name="name" autocomplete="off" required placeholder="Имя">
                            <input class="form__input" data-mask1 type="tel" name="phone" autocomplete="off" required
                                   placeholder="8 (999)-999-99-99">
                            <label class="form__label">
                                <input class="form__checkbox" type="checkbox" required name="check" value="Даю согласие">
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
                    <button class="modal__btn btn" id="modal__btn-city" type="button">
                        <img loading="lazy" class="modal__btn-icon" src="{{ asset('images/modal-arrow.svg') }}" alt="">
                        Выбрать
                    </button>
                </div>
            </div>
        </section>
    </main>
@endsection
