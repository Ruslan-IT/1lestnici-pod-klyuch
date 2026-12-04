@extends('layouts.mezzaninearea')
<style>
    .block__info__price{
        color: red;
        font-weight: bold;
    }
    .hero {

    }
</style>

@section('content')
    <main class="main">
        <section class="hero hero--mezzanine" style="background-image: url('images/mezzaninearea2.jpg');">
            <div class="_container">
                <div class="hero__inner">
                    <div class="hero__headers">
                        <h1 class="hero__headers-title">Антресольный этаж</h1>

                        <h2 class="hero__headers-subtitle">на заказ в {{ $city->nominative_name }}</h2>

                        <p class="hero__headers-subtitle-p"><br>  от 15 000р. м. кв. <br> Минимальная заявка от 300 000р.</p>


                    </div>
                    <div class="hero__form">
                        <h4 class="hero__form-title">Бесплатная консультация специалиста
                            <span>и предварительный расчёт</span></h4>
                        <form class="hero__form-block form" action="{{ route('send') }}" method="post">
                            @csrf
                            <span class="form__desc">Оставьте ваш номер:</span>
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
                        <img  loading="lazy"    loading="lazy"   class="info__list-icon" src="images/info/info-1.svg" alt="icon">
                        <p class="info__list-text">Собственное производство  лестниц:
                            столярный цех и сварочная мастерская;</p>
                    </li>
                    <li class="info__list-item">
                        <img  loading="lazy"   class="info__list-icon" src="images/info/info-2.svg" alt="icon">
                        <p class="info__list-text">Сделаем антресольный этаж
                            любой сложности под ключ;</p>
                    </li>
                    <li class="info__list-item">
                        <img  loading="lazy"   class="info__list-icon" src="images/info/info-3.svg" alt="icon">
                        <p class="info__list-text">Примеры  работ  на сайте.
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
                            За 10 лет работы мы научились делать
                            антресольные этажи с лестницей
                            под ключ на качественном и достойном уровне.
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
                        <img  loading="lazy"   class="about__box-img" src="images/uploads-webp/2021/09/about_me.jpg.webp" alt="author">
                        <div class="about__box-inner">
                            <span class="about__box-name">Владимир Баженов</span>
                            <span class="about__box-role">Основатель компании</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="catalog" class="product">
            <div class="_container">
                <h2 class="product__title title">Куда мы делаем антресольные этажи</h2>
                <div class="product__items">

                    <div class="product__item">
                        <a class="product__item-link" href="#block1">
                            <img loading="lazy" class="product__item-img" src="images/mezonin1.jpg" alt="Лестницы-из-металла">
                            <span class="product__item-name">Антресольный этаж в квартире <br>Антресольный этаж в доме</span>

                        </a>
                    </div>

                    <div class="product__item">
                        <a class="product__item-link" href="#block2">
                            <img loading="lazy" class="product__item-img" src="images/mezonin2.jpg" alt="Лестницы из дерева">
                            <span class="product__item-name">Антресольный этаж для офиса <br> коммерческих помещений</span>
                        </a>
                    </div>

                    <div class="product__item">
                        <a class="product__item-link" href="#block3">
                            <img loading="lazy" class="product__item-img" src="images/mezonin3.jpg" alt="Бетонная-лестница-отделка">
                            <span class="product__item-name">Антресольный этаж,<br> Мезонинный на склад, <br> на производство  </span>
                        </a>
                    </div>

                    <div class="product__item product__item-info">
                        <div class="product__item-block">
                            <h2 class="product__item-title">Не&nbsp;определились с&nbsp;выбором?</h2>
                            <p class="product__item-text">Наши специалисты всегда готовы вас&nbsp;проконсультировать
                                и&nbsp;дать предварительный расчёт</p>
                        </div>
                        <button class="product__item-btn btn modal__form-link">Заказать звонок</button>
                    </div>
                </div>
            </div>
        </section>

        <section class="mezzanine-video" aria-label="Видео об антресольных этажах">
            <div class="_container">
                <h2 class="mezzanine-video__title title">Видео с монтажа в живую...</h2>
                <div class="mezzanine-video__frame">
                    @php
                        $mezzanineVideo = trim((string) config('contacts.mezzanine_video_url'));
                        if (preg_match('#rutube\.ru/(?:video(?:/private)?|play/embed)/([a-f0-9]+)#i', $mezzanineVideo, $mezzanineMatch)) {
                            $mezzanineQuery = [];
                            $mezzanineParts = parse_url($mezzanineVideo);
                            if (!empty($mezzanineParts['query'])) {
                                parse_str($mezzanineParts['query'], $mezzanineQuery);
                            }
                            $mezzanineVideo = 'https://rutube.ru/play/embed/' . $mezzanineMatch[1] . '/';
                            if (!empty($mezzanineQuery['p'])) {
                                $mezzanineVideo .= '?p=' . rawurlencode($mezzanineQuery['p']);
                            }
                        }
                    @endphp
                    @if ($mezzanineVideo !== '' && preg_match('/\.(mp4|webm|ogg)(\?.*)?$/i', $mezzanineVideo))
                        <video class="mezzanine-video__media" controls preload="metadata" playsinline src="{{ $mezzanineVideo }}"></video>
                    @elseif ($mezzanineVideo !== '')
                        <iframe class="mezzanine-video__media" src="{{ $mezzanineVideo }}" title="Антресольные этажи" loading="lazy" allow="fullscreen; picture-in-picture" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe>
                    @else
                        <div class="mezzanine-video__placeholder">Видео будет подключено сюда</div>
                    @endif
                </div>
            </div>
        </section>

        <div class="mezzanine-galleries">
            @php
                $mezzanineGalleries = [
                    [
                        'title' => 'Антресольный этаж под ключ',
                        'price' => 'Заявка минимальная от 450 000 ₽',
                        'group' => 'mezzanine-turnkey',
                        'dir' => 'pod-klyuch',
                        'caption' => 'Антресольный этаж номер %d',
                        'start' => 1,
                    ],
                    [
                        'title' => 'Антресольный этаж из металла (без отделки)',
                        'price' => 'Заявка минимальная от 300 000 ₽',
                        'group' => 'mezzanine-metal',
                        'dir' => 'metall',
                        'caption' => 'Антресольный этаж номер %d',
                        'start' => 9,
                    ],
                    [
                        'title' => 'Мезонин для склада – производство',
                        'price' => 'Заявка минимальная от 600 000 ₽',
                        'group' => 'mezzanine-warehouse',
                        'dir' => 'mezonin',
                        'caption' => 'Мезонин номер %d',
                        'start' => 1,
                    ],
                ];
            @endphp
            @foreach ($mezzanineGalleries as $mezzanineGallery)
                @php
                    $mezzanineGalleryPath = public_path('images/mezzanine/' . $mezzanineGallery['dir']);
                    $mezzanineGalleryFiles = [];
                    if (is_dir($mezzanineGalleryPath)) {
                        foreach (scandir($mezzanineGalleryPath) as $mezzanineGalleryName) {
                            $mezzanineGalleryExt = strtolower(pathinfo($mezzanineGalleryName, PATHINFO_EXTENSION));
                            if (in_array($mezzanineGalleryExt, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                                $mezzanineGalleryFiles[] = $mezzanineGalleryName;
                            }
                        }
                        usort($mezzanineGalleryFiles, static function ($left, $right) {
                            return strnatcasecmp($left, $right);
                        });
                    }
                @endphp
                <section class="mezzanine-gallery" aria-label="{{ $mezzanineGallery['title'] }}">
                    <div class="_container">
                        <h2 class="mezzanine-gallery__title title">{{ $mezzanineGallery['title'] }}</h2>
                        <p class="mezzanine-gallery__price">{{ $mezzanineGallery['price'] }}</p>
                        @if (count($mezzanineGalleryFiles) === 0)
                            <p class="mezzanine-gallery__empty">Фотографии для этого блока ещё не добавлены.</p>
                        @else
                            <div class="mezzanine-gallery__grid">
                                @foreach ($mezzanineGalleryFiles as $mezzanineGalleryIndex => $mezzanineGalleryFile)
                                    @php
                                        $mezzanineCaption = sprintf($mezzanineGallery['caption'], $mezzanineGallery['start'] + $mezzanineGalleryIndex);
                                        $mezzaninePhoto = asset('images/mezzanine/' . $mezzanineGallery['dir'] . '/' . rawurlencode($mezzanineGalleryFile));
                                    @endphp
                                    <figure class="mezzanine-gallery__item">
                                        <a class="mezzanine-gallery__link" href="{{ $mezzaninePhoto }}" data-fancybox="{{ $mezzanineGallery['group'] }}" data-caption="{{ $mezzanineCaption }}">
                                            <span class="mezzanine-gallery__frame">
                                                <img class="mezzanine-gallery__image" src="{{ $mezzaninePhoto }}" alt="{{ $mezzanineCaption }}" loading="lazy" decoding="async">
                                            </span>
                                        </a>
                                        <figcaption class="mezzanine-gallery__caption">{{ $mezzanineCaption }}</figcaption>
                                    </figure>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </section>
            @endforeach
        </div>

        {{--<section id="block1" class="blocks"  >
            <div class="_container">
                <h2 class="about__title title">Антресольный этаж<br>каркасы металлические</h2>

                <div class="block5">

                    <div class="leftBlock5">
                        <div class="slider-win">
                            @for($i = 1; $i <= 9; $i++)
                                <a href="images/uploads/2022/03/antr_kark{{$i}}.webp" data-fancybox="gal1">
                                    <img loading="lazy"
                                         decoding="async" src="https://lestnici-pod-klyuch.ru/wp-content/uploads/2022/03/antr_kark{{$i}}.webp" />
                                </a>



                            @endfor
                        </div>
                        <div class="slider-controll">
                            @for($i = 1; $i <= 5; $i++)
                                <img decoding="async" src="images/uploads/2022/03/antr_kark{{$i}}.webp" alt="">
                            @endfor
                        </div>
                    </div>

                    <div class="rightBlock">
                        <div class="product__item product__item-info">
                            <div class="product__item-block">
                                <h2 class="product__item-title">Узнать стоимость </h2>
                                <p class="product__item-text">Наши специалисты всегда готовы вас проконсультировать
                                    и дать предварительный расчёт</p>
                            </div>

                            <div class="block__info">
                                <div class="block__info__text"> Антресольный этаж</div>
                                <div class="block__info__price">от 12 000 руб. м. кв.</div>
                            </div>



                            <div class="block__info__text"></div>

                            <button class="product__item-btn btn modal__form-link">Узнать стоимость </button>
                        </div>
                    </div>

                </div>
            </div>
        </section>--}}

        {{--<section id="block2" class="blocks"  >
            <div class="_container">
                <h2 class="about__title title">Антресольный этаж<br>+ лестница под ключ</h2>

                <div class="block5">

                    <div class="leftBlock5">
                        <div class="slider-win">
                            @for($i = 1; $i <= 9; $i++)
                                <a href="images/uploads/2022/03/antr{{$i}}.webp" data-fancybox="gal1">
                                    <img loading="lazy"
                                         decoding="async" src="https://lestnici-pod-klyuch.ru/wp-content/uploads/2022/03/antr{{$i}}.webp" />
                                </a>



                            @endfor
                        </div>
                        <div class="slider-controll">
                            @for($i = 1; $i <= 5; $i++)
                                <img decoding="async" src="images/uploads/2022/03/antr{{$i}}.webp" alt="">
                            @endfor
                        </div>
                    </div>

                    <div class="rightBlock">
                        <div class="product__item product__item-info">
                            <div class="product__item-block">
                                <h2 class="product__item-title">Узнать стоимость</h2>
                                <p class="product__item-text">Наши специалисты всегда готовы вас проконсультировать
                                    и дать предварительный расчёт</p>
                            </div>

                            <div class="block__info">
                                <div class="block__info__text"> Антресольный этаж + лестница под ключ</div>
                                <div class="block__info__price">от 650 000 руб.</div>
                            </div>



                            <div class="block__info__text"></div>

                            <button class="product__item-btn btn modal__form-link">Узнать стоимость </button>
                        </div>
                    </div>

                </div>
            </div>
        </section>--}}

       {{-- <section id="block3" class="blocks"  >
            <div class="_container">
                <h2 class="about__title title">Мезонинный этаж</h2>

                <div class="block5">

                    <div class="leftBlock5">
                        <div class="slider-win">
                            @for($i = 1; $i <= 9; $i++)
                                <a href="images/uploads/2022/03/mezonin{{$i}}.webp" data-fancybox="gal1">
                                    <img loading="lazy"
                                         decoding="async" src="https://lestnici-pod-klyuch.ru/wp-content/uploads/2022/03/mezonin{{$i}}.webp" />
                                </a>



                            @endfor
                        </div>
                        <div class="slider-controll">
                            @for($i = 1; $i <= 5; $i++)
                                <img decoding="async" src="images/uploads/2022/03/mezonin{{$i}}.webp" alt="">
                            @endfor
                        </div>
                    </div>

                    <div class="rightBlock">
                        <div class="product__item product__item-info">
                            <div class="product__item-block">
                                <h2 class="product__item-title">Узнать стоимость вашей лестницы</h2>
                                <p class="product__item-text">Наши специалисты всегда готовы вас проконсультировать
                                    и дать предварительный расчёт</p>
                            </div>

                            <div class="block__info">
                                <div class="block__info__text"> Антресольный этаж <br> + лестница под ключ</div>
                                <div class="block__info__price">от 650 000 руб.</div>
                            </div>



                            <div class="block__info__text"></div>

                            <button class="product__item-btn btn modal__form-link">Узнать стоимость мезонинного этажа</button>
                        </div>
                    </div>

                </div>
            </div>
        </section>--}}






        <section class="scheme">
            <div class="_container">
                <h2 class="scheme__title title">Как заказать Антресольный этаж</h2>
                <ol class="scheme__cards">
                    <li class="scheme__card">
                        <p class="scheme__card-text">Звонок, консультация со специалистом или напишите нам MAX, Telegram</p>
                    </li>
                    <li class="scheme__card">
                        <p class="scheme__card-text">Расчет стоимости <br> по фото или вашим размерам, проект если есть</p>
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
                <div class="request__inner" style="background-image: url('images/mezzaninearea_footer.jpg');">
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
                            <input class="form__input" data-mask1 type="tel" name="phone" autocomplete="off" required
                                   placeholder="8 (999)-999-99-99">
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
                    {{--                        <input class="form__input" data-mask1="" type="tel" name="phone" autocomplete="off" required="" placeholder="8(999)-999-99-99">--}}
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







