@extends('layouts.app', ['title' => 'Главная страница'])


@section('content')
    <main class="main">
        <section class="hero" style="background-image: url('images/uploads-webp/2021/06/logo1.jpeg');">
            <div class="_container">
                <div class="hero__inner">
                    <div class="hero__headers">
                        <h1 class="hero__headers-title">Изготовление лестниц</h1>

                        <h2 class="hero__headers-subtitle">на заказ в {{ $city->nominative_name }}</h2>


                    </div>
                    <div class="hero__form">
                        <h4 class="hero__form-title">Бесплатная консультация специалиста
                            <span>и предварительный расчёт</span></h4>
                        <form class="hero__form-block form" action="{{ route('send') }}" method="post">
                            @csrf
                            <span class="form__desc">Оставьте ваш номер:</span>
                            <input type="text" hidden name="city_id" value="{{ $city->id }}">
                            <input class="form__input" data-mask1 type="tel" name="phone" autocomplete="off" required
                                   placeholder="8(999)-999-99-99">
                            <label class="form__label">
                                <input class="form__checkbox" type="checkbox" required name="check"
                                       value="Даю согласие">
                                <span class="form__checkbox-style"></span>
                                Согласен с <a href="/user_agreement" target="_blank" style="text-decoration: underline;">
                                    политикой конфиденциальности
                                </a>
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
                        <p class="info__list-text">Собственное производство:
                            столярный цех и сварочная мастерская;</p>
                    </li>
                    <li class="info__list-item">
                        <img  loading="lazy"   class="info__list-icon" src="images/info/info-2.svg" alt="icon">
                        <p class="info__list-text">Сделаем лестницу любой
                            сложности под ключ;</p>
                    </li>
                    <li class="info__list-item">
                        <img  loading="lazy"   class="info__list-icon" src="images/info/info-3.svg" alt="icon">
                        <p class="info__list-text">Примеры работ на сайте.
                            Выезд инженера. Звоните!</p>
                    </li>
                </ul>
            </div>
        </div>
        <section id="catalog" class="product">
            <div class="_container">
                <h2 class="product__title title">Мы производим для вас</h2>
                <div class="product__items">
                    <div class="product__item">
                        <a class="product__item-link" href="#block1">
                            <img  loading="lazy"   class="product__item-img" src="images/uploads-webp/2021/09/т10-Лестницы-из-металла-2.jpg.webp" alt="Лестницы-из-металла">
                            <span class="product__item-name">Лестницы из металла от 260 000 р</span>
                        </a>
                    </div>
                    <div class="product__item">
                        <a class="product__item-link" href="{{ route('fire', ['city' => $city->id]) }}">
                            <img  loading="lazy"   class="product__item-img" src="images/uploads-webp/2021/07/т10-пожарная-лестница.jpg.webp" alt="img">
                            <span class="product__item-name">Пожарные лестницы от 170 000 р</span>
                        </a>
                    </div>
                    <div class="product__item">
                        <a class="product__item-link modal__form-link" href="#">
                            <img  loading="lazy"   class="product__item-img" src="images/uploads-webp/2021/07/т10-Уличные-лестницы.jpg.webp" alt="Уличные-лестницы">
                            <span class="product__item-name">Уличные лестницы от 100 000 р </span>
                        </a>
                    </div>
                    <div class="product__item">
                        <a class="product__item-link" href="{{ route('mezzaninearea', ['city' => $city->id]) }}">
                            <img  loading="lazy"   class="product__item-img" src="images/uploads/2022/03/antres_na_glavnoy.webp" alt="img">
                            <span class="product__item-name">Антресольный этаж от 300 000 р</span>
                        </a>
                    </div>
                    <div class="product__item">
                        <a class="product__item-link" href="{{ route('wood', ['city' => $city->id]) }}">
                            <img  loading="lazy"   class="product__item-img" src="images/uploads-webp/2021/07/т10-Лестницы-из-дерева.jpg.webp" alt="Лестницы из дерева">
                            <span class="product__item-name">Лестницы из дерева от 175 000 р </span>
                        </a>
                    </div>
                    <div class="product__item">
                        <a class="product__item-link" href="{{ route('otdelka', ['city' => $city->id]) }}">
                            <img  loading="lazy"   class="product__item-img" src="images/uploads-webp/2021/07/т10-перила.jpg.webp" alt="img">
                            <span class="product__item-name">Ограждения от 90 000 р </span>
                        </a>
                    </div>
                    <div class="product__item">
                        <a class="product__item-link" href="{{ route('spiral', ['city' => $city->id]) }}">
                            <img  loading="lazy"   class="product__item-img" src="images/uploads-webp/2021/11/т10-Бетонная-лестница-отделка-5.jpg.webp" alt="img">
                            <span class="product__item-name">Винтовые лестницы от 350 000 р</span>
                        </a>
                    </div>
                    <div class="product__item">
                        <a class="product__item-link" href="{{ route('otdelka', ['city' => $city->id]) }}">
                            <img  loading="lazy"   class="product__item-img" src="images/uploads-webp/2021/07/т10-Бетонная-лестница-отделка.jpg.webp" alt="Бетонная-лестница-отделка">
                            <span class="product__item-name">Бетонная и металлическая лестница (отделка) от 200 000 р </span>
                        </a>
                    </div>
                    <div class="product__item">
                        <a class="product__item-link" href="{{ route('floating', ['city' => $city->id]) }}">
                            <img  loading="lazy"   class="product__item-img" src="images/uploads-webp/2021/11/т10-Бетонная-лестница-отделка-1.jpg.webp" alt="img">
                            <span class="product__item-name">Парящие лестницы &#8212; Консольные лестницы от 1 200 000 р</span>
                        </a>
                    </div>





                    <div class="product__item product__item-info">
                        <div class="product__item-block">
                            <h2 class="product__item-title">Не определились с выбором?</h2>
                            <p class="product__item-text">Наши специалисты всегда готовы вас проконсультировать
                                и дать предварительный расчёт</p>
                        </div>
                        <button class="product__item-btn btn modal__form-link">Заказать звонок</button>
                    </div>
                </div>
            </div>
        </section>
        <section id="about" class="about">
            <div class="_container">
                <h2 class="about__title title">Давайте знакомиться</h2>
                <div class="about__inner">
                    <div class="about__info">
                        <p class="about__info-text">
                            Меня зовут Владимир Баженов, я являюсь основателем компании «Лестницы-под-ключ МТ».
                            За 10 лет работы мы научились делать Лестницы под ключ на качественном и достойном уровне.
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
                                <img  loading="lazy"   src="images/tg.svg" alt="icon" style="width:20%">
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

        <section id="block1" class="blocks"  >
            <div class="_container">
                <h2 class="about__title title">Посмотрите на лестницы, которые мы построили</h2>
                <h2 class="about__title ">Лестница металлическая открытая (под ключ) на ломаном косоуре</h2>
                <div class="block5">

                    <div class="leftBlock5">
                        <div class="slider-win">
                            <img  loading="lazy"    data-fancybox="gal1" src="images/uploads-webp/2021/09/1-главное-фото.jpg.webp" alt="">

                            @for($i = 1; $i <= 5; $i++)
                                <a data-fancybox="gal1"  href="images/uploads-webp/2021/07/{{$i}}otk.jpg.webp">
                                    <img  loading="lazy"   src="images/uploads-webp/2021/07/{{$i}}otk.jpg.webp" alt="">
                                </a>
                            @endfor
                        </div>
                        <div class="slider-controll">
                            <img  loading="lazy"   src="images/uploads-webp/2021/09/1-главное-фото.jpg.webp" alt="">
                            @for($i = 1; $i <= 5; $i++)
                                <img  loading="lazy"   src="images/uploads-webp/2021/07/{{$i}}otk.jpg.webp" alt="">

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
                                <div class="block__info__text">Каркас лестницы на ломаном косоуре</div>
                                <div class="block__info__price">90 000 руб.</div>
                            </div>
                            <div class="block__info">
                                <div class="block__info__text">Ступени бук/лиственница</div>
                                <div class="block__info__price">160 000 руб.</div>
                            </div>
                            <div class="block__info red">
                                <div class="block__info__text">Ели из дуба/ясеня</div>
                                <div class="block__info__price">+45 000 руб.</div>
                            </div>
                            <div class="block__info">
                                <div class="block__info__text">Кованые ограждения</div>
                                <div class="block__info__price">160 000 руб.</div>
                            </div>
                            <div class="block__info">
                                <div class="block__info__text">Итог</div>
                                <div class="block__info__price">410 000 руб.</div>
                            </div>
                            <div class="block__info__text">Стоимость зависит от количества ступеней, ширины и длины. Ограждения от заполнения и количества метров.</div>



                            <button data-title="Лестница металлическая открытая (под ключ) на ломаном косоуре" class="product__item-btn btn modal__form-link">Узнать стоимость вашей лестницы</button>
                        </div>
                    </div>


                </div>
            </div>



        </section>

        <section id="block2" class="blocks"  >
            <div class="_container">

                <h2 class="about__title ">Лестница металлическая открытая (под ключ) на ломаном косоуре</h2>
                <div class="block5">

                    <div class="leftBlock5">
                        <div class="slider-win">
                            <a data-fancybox="gal2"  href="images/uploads-webp/2021/09/5.jpg.webp">

                                <img  loading="lazy"   src="images/uploads-webp/2021/09/5.jpg.webp" alt="">
                            </a>
                            @for($i = 1; $i <= 4; $i++)

                                <a data-fancybox="gal2"  href="images/uploads-webp/2021/09/{{$i}}.jpg.webp">
                                    <img  loading="lazy"   src="images/uploads-webp/2021/09/{{$i}}.jpg.webp" alt="">
                                </a>

                            @endfor
                        </div>
                        <div class="slider-controll">


                                <img  loading="lazy"   src="images/uploads-webp/2021/09/5.jpg.webp" alt="">

                            @for($i = 1; $i <= 4; $i++)

                                <img  loading="lazy"   src="images/uploads-webp/2021/09/{{$i}}.jpg.webp" alt="">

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
                                <div class="block__info__text">Каркас лестницы на ломаном косоуре</div>
                                <div class="block__info__price">80 000 руб.</div>
                            </div>
                            <div class="block__info">
                                <div class="block__info__text">Ступени бук/лиственница</div>
                                <div class="block__info__price">160 000 руб.</div>
                            </div>
                             <div class="block__info red">
                                <div class="block__info__text">Ели из дуба/ясеня</div>
                                <div class="block__info__price">+45 000 руб.</div>
                            </div>


                            <div class="block__info">
                                <div class="block__info__text">Металлические ограждения</div>
                                <div class="block__info__price">90 000 руб.</div>
                            </div>
                            <div class="block__info">
                                <div class="block__info__text">Итог</div>
                                <div class="block__info__price">375 000 руб.</div>
                            </div>

                            <div class="block__info__text">Стоимость зависит от количества ступеней, ширины и длины. Ограждения от заполнения и количества метров.</div>


                            <button class="product__item-btn btn modal__form-link">Узнать стоимость вашей лестницы</button>
                        </div>
                    </div>


                </div>
            </div>



        </section>

        <section id="block3" class="blocks"  >
            <div class="_container">

                <h2 class="about__title ">Деревянная лестница на металлическом каркасе под полную обшивку деревом</h2>
                <div class="block5">

                    <div class="leftBlock5">
                        <div class="slider-win">

                            @for($i = 1; $i <= 5; $i++)
                                <a data-fancybox="gal3"  href="images/uploads-webp/2021/07/{{$i}}der.jpg.webp">
                                    <img  loading="lazy"   src="images/uploads-webp/2021/07/{{$i}}der.jpg.webp" alt="">
                                </a>
                            @endfor
                        </div>
                        <div class="slider-controll">

                            @for($i = 1; $i <= 5; $i++)
                                <img  loading="lazy"   src="images/uploads-webp/2021/07/{{$i}}der.jpg.webp" alt="">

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
                                <div class="block__info__text">Каркас металлический (закрытый)</div>
                                <div class="block__info__price">80 000 руб.</div>
                            </div>
                            <div class="block__info">
                                <div class="block__info__text">Обшивка деревом (ступени Бук, подступенники, плинтус МДФ)</div>
                                <div class="block__info__price">270 000 руб.</div>
                            </div>



                            <div class="block__info">
                                <div class="block__info__text">Ограждения Бук</div>
                                <div class="block__info__price">110 000 руб.</div>
                            </div>
                            <div class="block__info">
                                <div class="block__info__text">Итог</div>
                                <div class="block__info__price">460 000 руб.</div>
                            </div>

                            <div class="block__info__text">Стоимость зависит от количества ступеней, ширины и длины. Ограждения от заполнения и количества метров.</div>


                            <button class="product__item-btn btn modal__form-link">Узнать стоимость вашей лестницы</button>
                        </div>
                    </div>


                </div>
            </div>



        </section>

        {{--<section id="block4" class="blocks"  >
            <div class="_container">

                <h2 class="about__title ">Каркас лестницы на ломаном косоуре </h2>
                <div class="block5">

                    <div class="leftBlock5">
                        <div class="slider-win">

                            @for($i = 1; $i <= 3; $i++)
                                <a data-fancybox="gal4"  href="images/uploads-webp/2021/09/five{{$i}}.jpg.webp">
                                    <img  loading="lazy"   src="images/uploads-webp/2021/09/five{{$i}}.jpg.webp" alt="">
                                </a>
                            @endfor
                        </div>
                        <div class="slider-controll">

                            @for($i = 1; $i <= 3; $i++)
                                <img  loading="lazy"   src="images/uploads-webp/2021/09/five{{$i}}.jpg.webp" alt="">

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
                                <div class="block__info__text">Каркас лестницы на ломаном косоуре</div>
                                <div class="block__info__price">80 000 руб.</div>
                            </div>

                            <div class="block__info">
                                <div class="block__info__text">Итог</div>
                                <div class="block__info__price">80 000 руб.</div>
                            </div>

                            <div class="block__info__text">Стоимость зависит от количества ступеней, ширины и длины. Ограждения от заполнения и количества метров.</div>


                            <button class="product__item-btn btn modal__form-link">Узнать стоимость вашей лестницы</button>
                        </div>
                    </div>


                </div>
            </div>



        </section>--}}

        <section id="block5" class="blocks"  >
            <div class="_container">

                <h2 class="about__title ">Лестница Открытая на монокосоуре  </h2>
                <div class="block5">

                    <div class="leftBlock5">
                        <div class="slider-win">
                            <a data-fancybox="gal5"  href="images/uploads-webp/2021/09/six6.jpg.webp">
                                <img  loading="lazy"   src="images/uploads-webp/2021/09/six6.jpg.webp" alt="">
                            </a>
                            @for($i = 1; $i <= 5; $i++)

                                <a data-fancybox="gal5"  href="images/uploads-webp/2021/09/six{{$i}}.jpg.webp">
                                    <img  loading="lazy"   src="images/uploads-webp/2021/09/six{{$i}}.jpg.webp" alt="">
                                </a>


                            @endfor
                        </div>
                        <div class="slider-controll">

                            <img  loading="lazy"   src="images/uploads-webp/2021/09/six6.jpg.webp" alt="">

                            @for($i = 1; $i <= 5; $i++)

                                <img  loading="lazy"   src="images/uploads-webp/2021/09/six{{$i}}.jpg.webp" alt="">

                            @endfor
                        </div>
                    </div>

                    <div class="rightBlock">
                        <div class="product__item product__item-info">
                            <div class="product__item-block">
                                <h2 class="product__item-title">Узнать стоимость  лестницы на монокосоуре</h2>
                                <p class="product__item-text">Наши специалисты всегда готовы вас проконсультировать
                                    и дать предварительный расчёт</p>
                            </div>

                            <div class="block__info">
                                <div class="block__info__text">Каркас лестницы на ломаном косоуре</div>
                                <div class="block__info__price">115 000 руб.</div>
                            </div>
                            <div class="block__info">
                                <div class="block__info__text">Ступени дуб</div>
                                <div class="block__info__price">230 000 руб.</div>
                            </div>
                            <div class="block__info">
                                <div class="block__info__text">Ограждение </div>
                                <div class="block__info__price">125 000 руб.</div>
                            </div>



                            <div class="block__info">
                                <div class="block__info__text">Итог</div>
                                <div class="block__info__price">470 000 руб.</div>
                            </div>

                            <div class="block__info__text">Стоимость зависит от количества ступеней, ширины и длины. Ограждения от заполнения и количества метров.</div>


                            <button class="product__item-btn btn modal__form-link">Узнать стоимость вашей лестницы</button>
                        </div>
                    </div>


                </div>
            </div>



        </section>

        {{--<section id="block6" class="blocks"  >
            <div class="_container">

                <h2 class="about__title ">Каркас металлический (закрытый) 6</h2>
                <div class="block5">

                    <div class="leftBlock5">
                        <div class="slider-win">

                            @for($i = 1; $i <= 2; $i++)
                                <a data-fancybox="gal5"  href="images/uploads-webp/2021/09/seven{{$i}}.jpg.webp">
                                    <img  loading="lazy"   src="images/uploads-webp/2021/09/seven{{$i}}.jpg.webp" alt="">
                                </a>
                            @endfor
                        </div>
                        <div class="slider-controll">

                            @for($i = 1; $i <= 2; $i++)
                                <img  loading="lazy"   src="images/uploads-webp/2021/09/seven{{$i}}.jpg.webp" alt="">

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
                                <div class="block__info__text">Каркас металлический (закрытый)</div>
                                <div class="block__info__price">80 000 руб.</div>
                            </div>

                            <div class="block__info">
                                <div class="block__info__text">Итог</div>
                                <div class="block__info__price">80 000 руб.</div>
                            </div>

                            <div class="block__info__text">Стоимость зависит от количества ступеней, ширины и длины. Ограждения от заполнения и количества метров.</div>


                            <button class="product__item-btn btn modal__form-link">Узнать стоимость вашей лестницы</button>
                        </div>
                    </div>


                </div>
            </div>



        </section>--}}

        {{--<section id="block7" class="blocks"  >
            <div class="_container">

                <h2 class="about__title ">Лестница полностью из дуба 7</h2>
                <div class="block5">

                    <div class="leftBlock5">
                        <div class="slider-win">

                            @for($i = 1; $i <= 2; $i++)
                                <a data-fancybox="gal5"  href="images/uploads-webp/2021/09/eight{{$i}}.jpg.webp">
                                    <img  loading="lazy"   src="images/uploads-webp/2021/09/eight{{$i}}.jpg.webp" alt="">
                                </a>
                            @endfor
                        </div>
                        <div class="slider-controll">

                            @for($i = 1; $i <= 2; $i++)
                                <img  loading="lazy"   src="images/uploads-webp/2021/09/eight{{$i}}.jpg.webp" alt="">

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
                                <div class="block__info__text">Лестница полностью из дуба</div>
                                <div class="block__info__price">230 000 руб.</div>
                            </div>

                            <div class="block__info">
                                <div class="block__info__text">Ограждения дуб</div>
                                <div class="block__info__price">80 000 руб.</div>
                            </div>



                            <div class="block__info">
                                <div class="block__info__text">Итог</div>
                                <div class="block__info__price">310 000 руб.</div>
                            </div>

                            <div class="block__info__text">Стоимость зависит от количества ступеней, ширины и длины. Ограждения от заполнения и количества метров.</div>


                            <button class="product__item-btn btn modal__form-link">Узнать стоимость вашей лестницы</button>
                        </div>
                    </div>


                </div>
            </div>



        </section>--}}

        <div class="_container">
            <h2 class="projects__title title">Каталог лестниц и их стоимость</h2>
        </div>
        <section id="block8" class="blocks"  >
            <div class="_container">

                <div class="block__new">
                    <div class="leftBlock__new">
                        <div class="leftBlock__new__img">
                            <img  loading="lazy"   src="images/uploads-webp/2021/06/15-15.jpg.webp" alt="">
                        </div>
                        <div class="leftBlock__new__text">
                            <h3>
                                Лестница Закрытая (П-образная) с площадкой
                                Каркас металлический лестницы
                            </h3>

                            <p>
                            </p>
                            <h3>80 000 руб.</h3>

                        </div>
                    </div>
                    <div class="rightBlock__new">
                        <div class="rightBlock__new__img">

                            <img  loading="lazy"   src="images/uploads-webp/2021/06/15.jpg.webp" alt="">

                        </div>

                        <div class="rightBlock__new__text">

                            <h3>Лестница Закрытая (П-образная) с площадкой
                                Лестница под ключ
                            </h3>
                            <p>Обшивка лестницы (ступени Дуб, остальное МДФ) 350 000 рублей
                                Ограждения (перила) 145 000 рублей
                            </p>
                            <h3>575 000 руб.</h3>
                        </div>
                    </div>

                </div>
                <div class="block__button">

                    <button class="product__item-btn btn modal__form-link">Хочу такую</button>
                </div>
            </div>
        </section>
        <section id="block9" class="blocks"  >
            <div class="_container">

                <div class="block__new">
                    <div class="leftBlock__new">
                        <div class="leftBlock__new__img">
                            <img  loading="lazy"   src="images/uploads-webp/2021/06/10-10.jpg.webp" alt="">
                        </div>
                        <div class="leftBlock__new__text">
                            <h3>
                                Лестница Закрытая (П-образная) с поворотными ступенями <br>Каркас металлический, лестницы
                            </h3>

                            <p>
                            </p>
                            <h3>80 000 руб.</h3>

                        </div>
                    </div>
                    <div class="rightBlock__new">
                        <div class="rightBlock__new__img">

                            <img  loading="lazy"   src="images/uploads-webp/2021/06/10.jpg.webp" alt="">

                        </div>

                        <div class="rightBlock__new__text">

                            <h3>Лестница Закрытая (П-образная) с поворотными ступенями <br>
                                Лестница под ключ
                            </h3>
                            <p>
                                Обшивка лестницы (ступени Ясень, остальное МДФ) 370 000 рублей <br>
                                Ограждения (перила) 155 000 рублей <br>
                                Дверь 40 000 рублей <br>
                            </p>
                            <h3>645 000 руб.</h3>
                        </div>
                    </div>

                </div>
                <div class="block__button">

                    <button class="product__item-btn btn modal__form-link">Хочу такую</button>
                </div>
            </div>
        </section>
        <section id="block10" class="blocks"  >
            <div class="_container">

                <div class="block__new">
                    <div class="leftBlock__new">
                        <div class="leftBlock__new__img">
                            <img  loading="lazy"   src="images/uploads-webp/2021/06/6-6.jpg.webp" alt="">
                        </div>
                        <div class="leftBlock__new__text">
                            <h3>
                                Лестница Закрытая (Г-образная) с площадкой <br>Каркас металлический, лестницы
                            </h3>

                            <p>
                            </p>
                            <h3>80 000 руб.</h3>

                        </div>
                    </div>
                    <div class="rightBlock__new">
                        <div class="rightBlock__new__img">

                            <img  loading="lazy"   src="images/uploads-webp/2021/06/6.jpg.webp" alt="">

                        </div>

                        <div class="rightBlock__new__text">

                            <h3>Лестница Закрытая (Г-образная) с площадкой <br>
                                Лестница под ключ
                            </h3>
                            <p>
                                Обшивка лестницы (ступени Лиственница, остальное МДФ) 250 000 рублей<br>
                                Ограждения (перила) 90 000 рублей <br>

                            </p>
                            <h3>420 000 руб.</h3>
                        </div>
                    </div>

                </div>
                <div class="block__button">

                    <button class="product__item-btn btn modal__form-link">Хочу такую</button>
                </div>
            </div>
        </section>
        <section id="block11" class="blocks"  >
            <div class="_container">

                <div class="block__new">
                    <div class="leftBlock__new">
                        <div class="leftBlock__new__img">
                            <img  loading="lazy"   src="images/uploads-webp/2021/06/3-3.jpg.webp" alt="">
                        </div>
                        <div class="leftBlock__new__text">
                            <h3>
                                Лестница Закрытая (Г- образная) с поворотными ступенями<br>Каркас металлический лестницы
                            </h3>

                            <p>
                            </p>
                            <h3>80 000 руб.</h3>

                        </div>
                    </div>
                    <div class="rightBlock__new">
                        <div class="rightBlock__new__img">

                            <img  loading="lazy"   src="images/uploads-webp/2021/06/3.jpg.webp" alt="">

                        </div>

                        <div class="rightBlock__new__text">

                            <h3>Лестница Закрытая (Г- образная) с поворотными ступенями<br>
                                Лестница под ключ
                            </h3>
                            <p>
                                Обшивка лестницы (ступени Дуб, остальное МДФ) 300 000 рублей<br>
                                Ограждения (перила) 60 000 рублей <br>

                            </p>
                            <h3>440 000 руб.</h3>
                        </div>
                    </div>

                </div>
                <div class="block__button">

                    <button class="product__item-btn btn modal__form-link">Хочу такую</button>
                </div>
            </div>
        </section>
        <section id="block12" class="blocks"  >
            <div class="_container">

                <div class="block__new">
                    <div class="leftBlock__new">
                        <div class="leftBlock__new__img">
                            <img  loading="lazy"   src="images/uploads-webp/2021/06/12-12.jpg.webp" alt="">
                        </div>
                        <div class="leftBlock__new__text">
                            <h3>
                                Лестница Открытая (П-образная) на ломаном косоуре с площадкой<br>Каркас металлический лестницы
                            </h3>

                            <p>
                            </p>
                            <h3>80 000 руб.</h3>

                        </div>
                    </div>
                    <div class="rightBlock__new">
                        <div class="rightBlock__new__img">

                            <img  loading="lazy"   src="images/uploads-webp/2021/06/12.jpg.webp" alt="">

                        </div>

                        <div class="rightBlock__new__text">

                            <h3>Лестница Открытая (П-образная) на ломаном косоуре с площадкой<br>
                                Лестница под ключ
                            </h3>
                            <p>
                                ступени Дуб 130 000 рублей<br>
                                Ограждения (перила) 100 000 рублей <br>

                            </p>
                            <h3>310 000 руб.</h3>
                        </div>
                    </div>

                </div>
                <div class="block__button">

                    <button class="product__item-btn btn modal__form-link">Хочу такую</button>
                </div>
            </div>
        </section>


        <section id="block13" class="blocks"  >
            <div class="_container">

                <div class="block__new">
                    <div class="leftBlock__new">
                        <div class="leftBlock__new__img">
                            <img  loading="lazy"   src="images/uploads-webp/2021/06/8-8.jpg.webp" alt="">
                        </div>
                        <div class="leftBlock__new__text">
                            <h3>
                                Лестница Открытая (П-образная) на ломаном косоуре с поворотными ступенями<br>Каркас металлический лестницы
                            </h3>

                            <p>
                            </p>
                            <h3>80 000 руб.</h3>

                        </div>
                    </div>
                    <div class="rightBlock__new">
                        <div class="rightBlock__new__img">

                            <img  loading="lazy"   src="images/uploads-webp/2021/06/8.jpg.webp" alt="">

                        </div>

                        <div class="rightBlock__new__text">

                            <h3>Лестница Открытая (П-образная) на ломаном косоуре с поворотными ступенями<br>
                                Лестница под ключ
                            </h3>
                            <p>
                                ступени Дуб 210 000 рублей<br>
                                Ограждения (перила) 100 000 рублей <br>

                            </p>
                            <h3>390 000 руб.</h3>
                        </div>
                    </div>

                </div>
                <div class="block__button">

                    <button class="product__item-btn btn modal__form-link">Хочу такую</button>
                </div>
            </div>
        </section>
        <section id="block14" class="blocks"  >
            <div class="_container">

                <div class="block__new">
                    <div class="leftBlock__new">
                        <div class="leftBlock__new__img">
                            <img  loading="lazy"   src="images/uploads-webp/2021/06/4-4.jpg.webp" alt="">
                        </div>
                        <div class="leftBlock__new__text">
                            <h3>
                                Лестница Открытая (Г- образная) на ломаном косоуре с площадкой<br>Каркас металлический лестницы
                            </h3>

                            <p>
                            </p>
                            <h3>80 000 руб.</h3>

                        </div>
                    </div>
                    <div class="rightBlock__new">
                        <div class="rightBlock__new__img">

                            <img  loading="lazy"   src="images/uploads-webp/2021/06/4.jpg.webp" alt="">

                        </div>

                        <div class="rightBlock__new__text">

                            <h3>Лестница Открытая (Г- образная) на ломаном косоуре с площадкой<br>
                                Лестница под ключ
                            </h3>
                            <p>
                                ступени Бук 170 000 рублей<br>
                                Ограждения (перила) 100 000 рублей <br>

                            </p>
                            <h3>350 000 руб.</h3>
                        </div>
                    </div>

                </div>
                <div class="block__button">

                    <button class="product__item-btn btn modal__form-link">Хочу такую</button>
                </div>
            </div>
        </section>
        <section id="block15" class="blocks"  >
            <div class="_container">

                <div class="block__new">
                    <div class="leftBlock__new">
                        <div class="leftBlock__new__img">
                            <img  loading="lazy"   src="images/uploads-webp/2021/06/2-2.jpg.webp" alt="">
                        </div>
                        <div class="leftBlock__new__text">
                            <h3>
                                Лестница Открытая (Г — образная) на ломаном косоуре с поворотными ступенями<br>Каркас металлический лестницы
                            </h3>

                            <p>
                            </p>
                            <h3>80 000 руб.</h3>

                        </div>
                    </div>
                    <div class="rightBlock__new">
                        <div class="rightBlock__new__img">

                            <img  loading="lazy"   src="images/uploads-webp/2021/06/2.jpg.webp" alt="">

                        </div>

                        <div class="rightBlock__new__text">

                            <h3>Лестница Открытая (Г — образная) на ломаном косоуре с поворотными ступенями<br>
                                Лестница под ключ
                            </h3>
                            <p>
                                ступени Сосна 75 000 рублей<br>
                                Ограждения (перила) 100 000 рублей <br>

                            </p>
                            <h3>255 000 руб.</h3>
                        </div>
                    </div>

                </div>
                <div class="block__button">

                    <button class="product__item-btn btn modal__form-link">Хочу такую</button>
                </div>
            </div>
        </section>
        <section id="block16" class="blocks"  >
            <div class="_container">

                <div class="block__new">
                    <div class="leftBlock__new">
                        <div class="leftBlock__new__img">
                            <img  loading="lazy"   src="images/uploads-webp/2021/06/13-13.jpg.webp" alt="">
                        </div>
                        <div class="leftBlock__new__text">
                            <h3>
                                Лестница Открытая (П-образная) на монокосоуре с площадкой<br>Каркас металлический лестницы
                            </h3>

                            <p>
                            </p>
                            <h3>115 000 руб.</h3>

                        </div>
                    </div>
                    <div class="rightBlock__new">
                        <div class="rightBlock__new__img">

                            <img  loading="lazy"   src="images/uploads-webp/2021/06/13.jpg.webp" alt="">

                        </div>

                        <div class="rightBlock__new__text">

                            <h3>Лестница Открытая (П-образная) на монокосоуре с площадкой<br>
                                Лестница под ключ
                            </h3>
                            <p>
                                ступени Бук, Лиственница 160 000 рублей<br>
                                Ограждения (перила) 80 000 рублей <br>

                            </p>
                            <h3>355 000 руб.</h3>
                        </div>
                    </div>

                </div>
                <div class="block__button">

                    <button class="product__item-btn btn modal__form-link">Хочу такую</button>
                </div>
            </div>
        </section>
        <section id="block17" class="blocks"  >
            <div class="_container">

                <div class="block__new">
                    <div class="leftBlock__new">
                        <div class="leftBlock__new__img">
                            <img  loading="lazy"   src="images/uploads-webp/2021/06/9-9.jpg.webp" alt="">
                        </div>
                        <div class="leftBlock__new__text">
                            <h3>
                                Лестница Открытая (П — образная) на монокосоуре с поворотными ступенями<br>Каркас металлический лестницы
                            </h3>

                            <p>
                            </p>
                            <h3>115 000 руб.</h3>

                        </div>
                    </div>
                    <div class="rightBlock__new">
                        <div class="rightBlock__new__img">

                            <img  loading="lazy"   src="images/uploads-webp/2021/06/9.jpg.webp" alt="">

                        </div>

                        <div class="rightBlock__new__text">

                            <h3>Лестница Открытая (П — образная) на монокосоуре с поворотными ступенями<br>
                                Лестница под ключ
                            </h3>
                            <p>
                                ступени дуб, столбы и поручень 240 000 рублей<br>
                                Ограждения (перила) 85 000 рублей <br>
                                Столбы деревянные поручень 65 000 рублей <br>

                            </p>
                            <h3>505 000 руб.</h3>
                        </div>
                    </div>

                </div>
                <div class="block__button">

                    <button class="product__item-btn btn modal__form-link">Хочу такую</button>
                </div>
            </div>
        </section>
        <section id="block18" class="blocks"  >
            <div class="_container">

                <div class="block__new">
                    <div class="leftBlock__new">
                        <div class="leftBlock__new__img">
                            <img  loading="lazy"   src="images/uploads-webp/2021/06/5-5.jpg.webp" alt="">
                        </div>
                        <div class="leftBlock__new__text">
                            <h3>
                                Лестница Открытая (Г — образная) на монокосоуре с площадкой<br>Каркас металлический лестницы
                            </h3>

                            <p>
                            </p>
                            <h3>115 000 руб.</h3>

                        </div>
                    </div>
                    <div class="rightBlock__new">
                        <div class="rightBlock__new__img">

                            <img  loading="lazy"   src="images/uploads-webp/2021/06/5.jpg.webp" alt="">

                        </div>

                        <div class="rightBlock__new__text">

                            <h3>Лестница Открытая (Г — образная) на монокосоуре с площадкой <br> Лестница под ключ
                            </h3>
                            <p>
                                ступени Ясень 200 000 рублей<br>
                                Ограждения (перила) 70 000 рублей<br>
                                Столбы деревянные поручень 70 000 рублей<br>

                            </p>
                            <h3>455 000 руб.</h3>
                        </div>
                    </div>

                </div>
                <div class="block__button">

                    <button class="product__item-btn btn modal__form-link">Хочу такую</button>
                </div>
            </div>
        </section>
        <section id="block19" class="blocks"  >
            <div class="_container">

                <div class="block__new">
                    <div class="leftBlock__new">
                        <div class="leftBlock__new__img">
                            <img  loading="lazy"   src="images/uploads-webp/2021/06/1-1.jpg.webp" alt="">
                        </div>
                        <div class="leftBlock__new__text">
                            <h3>
                                Лестница Открытая (П — образная) на центральном ломаном косоуре с площадкой<br>Каркас металлический лестницы
                            </h3>

                            <p>
                            </p>
                            <h3>115 000 руб.</h3>

                        </div>
                    </div>
                    <div class="rightBlock__new">
                        <div class="rightBlock__new__img">

                            <img  loading="lazy"   src="images/uploads-webp/2021/06/1.jpg.webp" alt="">

                        </div>

                        <div class="rightBlock__new__text">

                            <h3>Лестница Открытая (Г — образная) на монокосоуре с поворотными ступенями<br> Лестница под ключ
                            </h3>
                            <p>
                                ступени Бук 170 000 рублей<br>
                                Ограждения (перила) кованые 70 000 рублей<br>
                                Столбы деревянные поручень 60 000 рублей<br>

                            </p>
                            <h3>415 000 руб.</h3>
                        </div>
                    </div>

                </div>
                <div class="block__button">

                    <button class="product__item-btn btn modal__form-link">Хочу такую</button>
                </div>
            </div>
        </section>
        <section id="block20" class="blocks"  >
            <div class="_container">

                <div class="block__new">
                    <div class="leftBlock__new">
                        <div class="leftBlock__new__img">
                            <img  loading="lazy"   src="images/uploads-webp/2021/06/14-14.jpg.webp" alt="">
                        </div>
                        <div class="leftBlock__new__text">
                            <h3>
                                Лестница Открытая (П — образная) на центральном ломаном косоуре с площадкой<br>Каркас металлический лестницы
                            </h3>

                            <p>
                            </p>
                            <h3>115 000 руб.</h3>

                        </div>
                    </div>
                    <div class="rightBlock__new">
                        <div class="rightBlock__new__img">

                            <img  loading="lazy"   src="images/uploads-webp/2021/06/14.jpg.webp" alt="">

                        </div>

                        <div class="rightBlock__new__text">

                            <h3>Лестница Открытая (П — образная) на центральном ломаном косоуре с площадкой<br> Лестница под ключ
                            </h3>
                            <p>
                                ступени Дуб 200 000 рублей<br>
                                Ограждения (перила) 100 000 рублей<br>

                            </p>
                            <h3>415 000 руб.</h3>
                        </div>
                    </div>

                </div>
                <div class="block__button">

                    <button class="product__item-btn btn modal__form-link">Хочу такую</button>
                </div>
            </div>
        </section>
        <section id="block21" class="blocks"  >
            <div class="_container">

                <div class="block__new">
                    <div class="leftBlock__new">
                        <div class="leftBlock__new__img">
                            <img  loading="lazy"   src="images/uploads-webp/2021/06/11-11.jpg.webp" alt="">
                        </div>
                        <div class="leftBlock__new__text">
                            <h3>
                                Лестница Открытая (П — образная) на центральном ломаном косоуре с поворотными ступенями<br>Каркас металлический лестницы
                            </h3>

                            <p>
                            </p>
                            <h3>115 000 руб.</h3>

                        </div>
                    </div>
                    <div class="rightBlock__new">
                        <div class="rightBlock__new__img">

                            <img  loading="lazy"   src="images/uploads-webp/2021/06/11.jpg.webp" alt="">

                        </div>

                        <div class="rightBlock__new__text">

                            <h3>Лестница Открытая (П — образная) на центральном ломаном косоуре с поворотными ступенями<br> Лестница под ключ
                            </h3>
                            <p>
                                ступени Ясень 200 000 рублей<br>
                                Ограждения (перила) 100 000 рублей<br>

                            </p>
                            <h3>415 000 руб.</h3>
                        </div>
                    </div>

                </div>
                <div class="block__button">

                    <button class="product__item-btn btn modal__form-link">Хочу такую</button>
                </div>
            </div>
        </section>

        <section id="block22" class="blocks"  >
            <div class="_container">

                <div class="block__new">
                    <div class="leftBlock__new">
                        <div class="leftBlock__new__img">
                            <img  loading="lazy"   src="images/uploads-webp/2021/06/7-7.jpg.webp" alt="">
                        </div>
                        <div class="leftBlock__new__text">
                            <h3>
                                Лестница Открытая (Г — образная) на центральном ломаном косоуре с площадкой<br>Каркас металлический лестницы
                            </h3>

                            <p>
                            </p>
                            <h3>115 000 руб.</h3>

                        </div>
                    </div>
                    <div class="rightBlock__new">
                        <div class="rightBlock__new__img">

                            <img  loading="lazy"   src="images/uploads-webp/2021/06/7.jpg.webp" alt="">

                        </div>

                        <div class="rightBlock__new__text">

                            <h3>Лестница Открытая (Г — образная) на центральном ломаном косоуре с площадкой<br> Лестница под ключ
                            </h3>
                            <p>
                                ступени Ясень 190 000 рублей<br>
                                Ограждения (перила) 90 000 рублей<br>

                            </p>
                            <h3>395 000 руб.</h3>
                        </div>
                    </div>

                </div>
                <div class="block__button">

                    <button class="product__item-btn btn modal__form-link">Хочу такую</button>
                </div>
            </div>
        </section>
        <section id="block23" class="blocks"  >
            <div class="_container">

                <div class="block__new">
                    <div class="leftBlock__new">
                        <div class="leftBlock__new__img">
                            <img  loading="lazy"   src="images/uploads-webp/2021/06/17-17.jpg.webp" alt="">
                        </div>
                        <div class="leftBlock__new__text">
                            <h3>
                                Лестница Открытая (П — образная) на двух прямых косоурах<br>Каркас металлический лестницы
                            </h3>

                            <p>
                            </p>
                            <h3>210 000 руб.</h3>

                        </div>
                    </div>
                    <div class="rightBlock__new">
                        <div class="rightBlock__new__img">

                            <img  loading="lazy"   src="images/uploads-webp/2021/06/17.jpg.webp" alt="">

                        </div>

                        <div class="rightBlock__new__text">

                            <h3>Лестница Открытая (П — образная) на двух прямых косоурах <br> Лестница под ключ
                            </h3>
                            <p>
                                ступени Ясень 195 000 рублей<br>
                                Ограждения (перила) 90 000 рублей<br>

                            </p>
                            <h3>495 000 руб.</h3>
                        </div>
                    </div>

                </div>
                <div class="block__button">

                    <button class="product__item-btn btn modal__form-link">Хочу такую</button>
                </div>
            </div>
        </section>
        <section id="block24" class="blocks"  >
            <div class="_container">

                <div class="block__new">
                    <div class="leftBlock__new">
                        <div class="leftBlock__new__img">
                            <img  loading="lazy"   src="images/uploads-webp/2021/06/16-16.jpg.webp" alt="">
                        </div>
                        <div class="leftBlock__new__text">
                            <h3>
                                Лестница Открытая (Г — образная) на двух прямых косоурах<br>Каркас металлический лестницы
                            </h3>

                            <p>
                            </p>
                            <h3>210 000 руб.</h3>

                        </div>
                    </div>
                    <div class="rightBlock__new">
                        <div class="rightBlock__new__img">

                            <img  loading="lazy"   src="images/uploads-webp/2021/06/16.jpg.webp" alt="">

                        </div>

                        <div class="rightBlock__new__text">

                            <h3>Лестница Открытая (Г — образная) на двух прямых косоурах <br> Лестница под ключ
                            </h3>
                            <p>
                                ступени Дуб 200 000 рублей <br>
                                Ограждения (перила) 90 000 рублей<br>

                            </p>
                            <h3>500 000 руб.</h3>
                        </div>
                    </div>

                </div>
                <div class="block__button">

                    <button class="product__item-btn btn modal__form-link">Хочу такую</button>
                </div>
            </div>
        </section>
        <section id="block25" class="blocks"  >
            <div class="_container">

                <div class="block__new">
                    <div class="leftBlock__new">
                        <div class="leftBlock__new__img">
                            <img  loading="lazy"   src="images/uploads-webp/2021/06/18-18.jpg.webp" alt="">
                        </div>
                        <div class="leftBlock__new__text">
                            <h3>
                                Лестница Открытая (Г — образная) на тетивах из швеллера<br>Каркас металлический лестницы
                            </h3>

                            <p>
                            </p>
                            <h3>145 000 руб.</h3>

                        </div>
                    </div>
                    <div class="rightBlock__new">
                        <div class="rightBlock__new__img">

                            <img  loading="lazy"   src="images/uploads-webp/2021/06/18.jpg.webp" alt="">

                        </div>

                        <div class="rightBlock__new__text">

                            <h3>Лестница Открытая (Г — образная) на тетивах из швеллера <br> Лестница под ключ
                            </h3>
                            <p>
                                ступени Ясень 190 000 рублей<br>
                                Ограждения (перила) 100 000 рублей<br>

                            </p>
                            <h3>435 000 руб.</h3>
                        </div>
                    </div>

                </div>
                <div class="block__button">

                    <button class="product__item-btn btn modal__form-link">Хочу такую</button>
                </div>
            </div>
        </section>


        <section id="block88" class="blocks">
            <div class="wrapcontentinblocks">
                <h2 class="h2Inblock8White">Фото с производства и монтажа</h2>
                <h5>Сварочный цех</h5>
                <div class="block__img__main">

                    <div class="block__img__left">
                        <img  loading="lazy"   decoding="async" src="images/uploads-webp/2021/07/1-768x576.jpg.webp" alt="">
                    </div>

                    <div class="block__img__right">
                        <div class="block__img__right__top">
                            <img  loading="lazy"   decoding="async" src="images/uploads-webp/2021/07/5-300x225.jpg.webp" alt="">
                            <img  loading="lazy"   decoding="async" src="images/uploads-webp/2021/07/4-300x225.jpg.webp" alt="">
                        </div>
                        <div class="block__img__right__bottom">
                            <img  loading="lazy"   decoding="async" src="images/uploads-webp/2021/07/3-300x225.jpg.webp" alt="">
                            <img  loading="lazy"   decoding="async" src="images/uploads-webp/2021/07/2-300x225.jpg.webp" alt="">
                        </div>
                    </div>

                </div>
            </div>
            <div class="wrapcontentinblocks">


                <h5>Столярная мастерская</h5>
                <div class="block__img__main">


                    <div class="block__img__left">
                        <img  loading="lazy"   decoding="async" src="images/uploads-webp/2021/07/1s-768x576.jpg.webp" alt="">
                    </div>

                    <div class="block__img__right">
                        <div class="block__img__right__top">
                            <img  loading="lazy"   decoding="async" src="images/uploads-webp/2021/07/2s-300x225.jpg.webp" alt="">
                            <img  loading="lazy"   decoding="async" src="images/uploads-webp/2021/07/3s-300x225.jpg.webp" alt="">
                        </div>
                        <div class="block__img__right__bottom">
                            <img  loading="lazy"   decoding="async" src="images/uploads-webp/2021/07/4s-300x225.jpg.webp" alt="">
                            <img  loading="lazy"   decoding="async" src="images/uploads-webp/2021/07/5s-300x225.jpg.webp" alt="">
                        </div>
                    </div>

                </div>
            </div>





        </section>


        <section id="block__color" class="blocks">

            <div >
                <h2 class="h2Inblock9Black">10 вариантов отделки лестниц</h2>
            </div>

            <div class="block__color__top">

                <div class="block__color__top__img">
                    <img  loading="lazy"   src="images/uploads-webp/2021/04/sosna-150x150.png.webp" alt="">
                    <p class="name_material">Сосна</p>
                </div>
                <div class="block__color__top__img">
                    <img  loading="lazy"   src="images/uploads-webp/2021/04/listvennica-150x150.png.webp" alt="">
                    <p class="name_material">Лиственница</p>
                </div>
                <div class="block__color__top__img">
                    <img  loading="lazy"   src="images/uploads-webp/2021/04/buk-150x150.png.webp" alt="">
                    <p class="name_material">Бук</p>
                </div>
                <div class="block__color__top__img">
                    <img  loading="lazy"   src="images/uploads-webp/2021/04/dub-150x150.png.webp" alt="">
                    <p class="name_material">Дуб</p>
                </div>
                <div class="block__color__top__img">
                    <img  loading="lazy"   src="images/uploads-webp/2021/04/yasen-150x150.png.webp" alt="">
                    <p class="name_material">Ясень</p>
                </div>

            </div>
            <div class="block__color__top">

                <div class="block__color__top__img">
                    <img  loading="lazy"   src="images/uploads-webp/2021/04/plitka-150x150.png.webp" alt="">
                    <p class="name_material">Плитка</p>
                </div>
                <div class="block__color__top__img metall">
                    <img  loading="lazy"   src="images/metall.jpg" alt="">
                    <p class="name_material">Металл ПВЛ</p>
                </div>
                <div class="block__color__top__img metall">
                    <img  loading="lazy"   src="images/rif.jpg" alt="">
                    <p class="name_material">Лист рифленный</p>
                </div>
                <div class="block__color__top__img">
                    <img  loading="lazy"   src="images/uploads-webp/2021/04/terrasnaya-150x150.png.webp" alt="">
                    <p class="name_material">Террасная доска</p>
                </div>
                <div class="block__color__top__img">
                    <img  loading="lazy"   src="images/uploads-webp/2021/04/kamen-150x150.png.webp" alt="">
                    <p class="name_material">Камень</p>
                </div>

            </div>




        </section>

        <section class="color__block">
            <div class="_container">
                <h2 class="scheme__title title">6 самых популярных цветов, окраски металлических лестниц.
                    Если Вам нужен другой цвет, мы окрасим в любой другой.</h2>

                <div class="color__block__img">

                    <div class="color__img">
                        <img  loading="lazy"   src="images/uploads-webp/2021/04/brown-150x150.png.webp" alt="">
                        <p class="name_material">Коричневый</p>
                    </div>
                    <div class="color__img">
                        <img  loading="lazy"   src="images/uploads-webp/2021/04/light-brown-150x150.png.webp" alt="">
                        <p class="name_material">Светло <br>коричневый</p>
                    </div>
                    <div class="color__img">
                        <img  loading="lazy" class="white__img"  src="images/uploads-webp/2021/04/Screenshot_6.jpg" alt="">
                        <p class="name_material">Белый</p>
                    </div>
                    <div class="color__img">
                        <img  loading="lazy" class="white__img"  src="images/uploads-webp/2021/04/Screenshot_7.jpg" alt="">
                        <p class="name_material">Черный</p>
                    </div>
                    <div class="color__img">
                        <img  loading="lazy"   src="images/uploads-webp/2021/04/serebr-seraya-150x150.png.webp" alt="">
                        <p class="name_material">Серебристо <br> серый</p>
                    </div>
                    <div class="color__img">
                        <img  loading="lazy"   src="images/uploads-webp/2021/04/seraya-150x150.png.webp" alt="">
                        <p class="name_material">Серый</p>
                    </div>



                </div>

            </div>
        </section>





























        <section class="scheme">
            <div class="_container">
                <h2 class="scheme__title title">Как заказать изготовление лестницы?</h2>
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
                <div class="request__inner" style="background-image: url('images/footer_img2.jpg');">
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
                                   placeholder="8(999)-999-99-99">
                            <label class="form__label">
                                <input class="form__checkbox" type="checkbox" required name="check"
                                       value="Даю согласие">
                                <span class="form__checkbox-style"></span>
                                Согласен с <a href="/user_agreement" target="_blank" style="text-decoration: underline;">
                                    политикой конфиденциальности
                                </a>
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





