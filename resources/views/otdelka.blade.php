@extends('layouts.otdelka')
<style>
    .block__info__price{
        color: red;
        font-weight: bold;
    }
</style>

@section('content')
    <main class="main">
        <section class="hero" style="background-image: url('images/fonblock1-10.webp');">
            <div class="_container">
                <div class="hero__inner">
                    <div class="hero__headers">
                        <h1 class="hero__headers-title">Отделка лестниц</h1>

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
                                   placeholder="8 (999)-999-99-99">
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

        <section id="block1" class="blocks"  >
            <div class="_container">
                <h2 class="about__title title">Облицовка бетонной лестницы натуральным камнем
                </h2>

                <div class="block5">

                    <div class="leftBlock5">
                        <div class="slider-win">

                            <a href="images/uploads/2021/10/1-главное-фото-1-3-14.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-14.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-13.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-13.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-12.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-12.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-11.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-11.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-10.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-10.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-9.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-9.jpg" /></a>



                        </div>
                        <div class="slider-controll">



                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-14.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-13.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-12.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-11.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-10.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-9.jpg" alt="">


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
                                <div class="block__info__text">Облицовка бетонной лестницы натуральным камнем</div>
                                <div class="block__info__price">от 300 000 руб.</div>
                            </div>






                            <div class="block__info__text">Стоимость зависит от количества ступеней, ширины и длины. Ограждения от заполнения и количества метров.</div>



                            <button class="product__item-btn btn modal__form-link">УЗНАТЬ СТОИМОСТЬ отделки камнем</button>
                        </div>
                    </div>


                </div>
            </div>



        </section>

        <section id="block2" class="blocks"  >
            <div class="_container">
                <h2 class="about__title title">Отделка бетонной лестницы массивом дерева
                </h2>

                <div class="block5">

                    <div class="leftBlock5">
                        <div class="slider-win">

                            <a href="images/uploads/2021/10/1-главное-фото-1-3-21.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-21.jpg"  /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-20.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-20.jpg"  /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-19.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-19.jpg"  /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-18.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-18.jpg"  /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-17.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-17.jpg"  /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-16.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-16.jpg"  /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-15.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-15.jpg"  /></a>



                        </div>
                        <div class="slider-controll">



                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-21.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-20.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-19.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-18.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-17.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-16.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-15.jpg" alt="">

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
                                <div class="block__info__text">Отделка лестниц сосна</div>
                                <div class="block__info__price">230 000 руб.</div>
                            </div>
                             <div class="block__info">
                                <div class="block__info__text">Отделка лестниц лиственница</div>
                                <div class="block__info__price">360 000 руб.</div>
                            </div>
                            <div class="block__info">
                                <div class="block__info__text">Отделка лестниц дуб</div>
                                <div class="block__info__price">500 000 руб.</div>
                            </div>

                            <div class="block__info__text">Стоимость зависит от количества ступеней, ширины и длины. Ограждения от заполнения и количества метров.</div>
                            <button class="product__item-btn btn modal__form-link">УЗНАТЬ СТОИМОСТЬ отделки камнем</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="block3" class="blocks"  >
            <div class="_container">
                <h2 class="about__title title">Отделка лестниц Лиственница

                </h2>

                <div class="block5">

                    <div class="leftBlock5">
                        <div class="slider-win">
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-25.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-25.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-24.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-24.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-23.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-23.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-22.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-22.jpg" /></a>


                        </div>
                        <div class="slider-controll">

                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-25.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-24.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-23.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-22.jpg" alt="">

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
                                <div class="block__info__text">Отделка лестниц сосна</div>
                                <div class="block__info__price">250 000 руб.</div>
                            </div>
                             <div class="block__info">
                                <div class="block__info__text">Отделка лестниц лиственница</div>
                                <div class="block__info__price">390 000 руб.</div>
                            </div>
                            <div class="block__info">
                                <div class="block__info__text">Отделка лестниц дуб</div>
                                <div class="block__info__price">520 000 руб.</div>
                            </div>

                            <div class="block__info__text">Стоимость зависит от количества ступеней, ширины и длины. Ограждения от заполнения и количества метров.</div>
                            <button class="product__item-btn btn modal__form-link">УЗНАТЬ СТОИМОСТЬ отделки камнем</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="block4" class="blocks"  >
            <div class="_container">
                <h2 class="about__title title">Отделка лестниц ясень


                </h2>

                <div class="block5">

                    <div class="leftBlock5">
                        <div class="slider-win">
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-31.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-31.jpg" /></a>
                            <a href="images/uploads/2021/10/15-1.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/15-1.jpg" /></a>
                            <a href="images/uploads/2021/10/13-1.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/13-1.jpg" /></a>
                            <a href="images/uploads/2021/10/14-1.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/14-1.jpg" /></a>
                            <a href="images/uploads/2021/10/12-1-1.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/12-1-1.jpg" /></a>
                            <a href="images/uploads/2021/10/10-1-scaled.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/10-1-scaled.jpg" /></a>


                        </div>
                        <div class="slider-controll">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-31.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/15-1.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/13-1.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/14-1.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/12-1-1.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/10-1-scaled.jpg" alt="">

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
                                <div class="block__info__text">Отделка лестниц сосна</div>
                                <div class="block__info__price">230 000 руб.</div>
                            </div>
                             <div class="block__info">
                                <div class="block__info__text">Отделка лестниц лиственница</div>
                                <div class="block__info__price">350 000 руб.</div>
                            </div>
                            <div class="block__info">
                                <div class="block__info__text">Отделка лестниц дуб</div>
                                <div class="block__info__price">450 000 руб.</div>
                            </div>
                            <div class="block__info">
                                <div class="block__info__text">Кованные ограждения</div>
                                <div class="block__info__price">150 000 руб.</div>
                            </div>


                            <div class="block__info__text">Стоимость зависит от количества ступеней, ширины и длины. Ограждения от заполнения и количества метров.</div>
                            <button class="product__item-btn btn modal__form-link">УЗНАТЬ СТОИМОСТЬ отделки камнем</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="block5" class="blocks"  >
            <div class="_container">
                <h2 class="about__title title">Отделка лестниц дуб



                </h2>

                <div class="block5">

                    <div class="leftBlock5">
                        <div class="slider-win">
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-29.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-29.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-28.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-28.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-27.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-27.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-26-1.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-26-1.jpg" /></a>


                        </div>
                        <div class="slider-controll">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-29.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-28.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-27.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-26-1.jpg" alt="">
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
                                <div class="block__info__text">Отделка лестниц сосна</div>
                                <div class="block__info__price">245 000 руб.</div>
                            </div>
                             <div class="block__info">
                                <div class="block__info__text">Отделка лестниц лиственница</div>
                                <div class="block__info__price">390 000 руб.</div>
                            </div>
                            <div class="block__info">
                                <div class="block__info__text">Отделка лестниц дуб</div>
                                <div class="block__info__price">500 000 руб.</div>
                            </div>

                            <div class="block__info__text">Стоимость зависит от количества ступеней, ширины и длины. Ограждения от заполнения и количества метров.</div>
                            <button class="product__item-btn btn modal__form-link">УЗНАТЬ СТОИМОСТЬ отделки камнем</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

       {{-- <section id="block6" class="blocks"  >
            <div class="_container">
                <h2 class="about__title title">Ограждения металлические
                </h2>

                <div class="block5">

                    <div class="leftBlock5">
                        <div class="slider-win">
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-11.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-11.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-1.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-1.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-2.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-2.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-3.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-3.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-4.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-4.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-5.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-6.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-6.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-7.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-7.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-8.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-8.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-9.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-9.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-10.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-10.jpg" /></a>
                            <a href="images/uploads/2021/11/1-главное-фото-1-3-30-5.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/11/1-главное-фото-1-3-30-5.jpg" alt=""></a>


                        </div>
                        <div class="slider-controll">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-11.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-1.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-2.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-3.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-4.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-6.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-7.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-8.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-9.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-10.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/11/1-главное-фото-1-3-30-5.jpg" alt="">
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
                                <div class="block__info__text">Стоимость (метр.)</div>
                                <div class="block__info__price">9 000 руб.</div>
                            </div>
                             <div class="block__info">
                                <div class="block__info__text">Минимальная заявка</div>
                                <div class="block__info__price">70 000 руб.</div>
                            </div>


                            <div class="block__info__text">Стоимость зависит от количества ступеней, ширины и длины. Ограждения от заполнения и количества метров.</div>
                            <button class="product__item-btn btn modal__form-link">УЗНАТЬ СТОИМОСТЬ отделки камнем</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="block7" class="blocks"  >
            <div class="_container">
                <h2 class="about__title title">Деревянные ограждения

                </h2>

                <div class="block5">

                    <div class="leftBlock5">
                        <div class="slider-win">
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-5-2.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-2.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-5-4.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-4.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-5-3.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-3.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-5-19.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-19.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-5-21.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-21.jpg" /></a>

                        </div>
                        <div class="slider-controll">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-1-1.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-2.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-4.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-3.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-19.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-21.jpg" alt="">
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
                                <div class="block__info__text">Сосна (м/п)</div>
                                <div class="block__info__price">5 000 руб.</div>
                            </div>
                             <div class="block__info">
                                <div class="block__info__text">Бук (м/п)</div>
                                <div class="block__info__price">8 500 руб.</div>
                            </div>
                             <div class="block__info">
                                <div class="block__info__text">Дуб (м/п)</div>
                                <div class="block__info__price">10 000 руб.</div>
                            </div>



                            <div class="block__info__text">Стоимость зависит от количества ступеней, ширины и длины. Ограждения от заполнения и количества метров.</div>
                            <button class="product__item-btn btn modal__form-link">УЗНАТЬ СТОИМОСТЬ отделки камнем</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="block8" class="blocks"  >
            <div class="_container">
                <h2 class="about__title title">Кованые ограждения
                </h2>

                <div class="block5">

                    <div class="leftBlock5">
                        <div class="slider-win">
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-5-5.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-5.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-5-6.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-6.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-5-7.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-7.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-5-8.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-8.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-5-9.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-9.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-5-10.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-10.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-5-11.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-11.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-5-12.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-12.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-5-13.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-13.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-5-15.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-15.jpg" /></a>

                        </div>
                        <div class="slider-controll">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-5.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-6.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-7.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-8.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-9.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-10.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-11.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-12.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-13.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-15.jpg" alt="">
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
                                <div class="block__info__text">Кованые ограждения (м/п)</div>
                                <div class="block__info__price">12 000 руб.</div>
                            </div>
                             <div class="block__info">
                                <div class="block__info__text">Минимальная заявка</div>
                                <div class="block__info__price">70 000 руб.</div>
                            </div>

                            <div class="block__info__text">Стоимость зависит от количества ступеней, ширины и длины. Ограждения от заполнения и количества метров.</div>
                            <button class="product__item-btn btn modal__form-link">УЗНАТЬ СТОИМОСТЬ отделки камнем</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="block9" class="blocks"  >
            <div class="_container">
                <h2 class="about__title title">Ограждения из нержавейки

                </h2>

                <div class="block5">

                    <div class="leftBlock5">
                        <div class="slider-win">
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-5-31.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-31.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-5-33.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-33.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-5-34.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-34.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-5-35.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-35.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-5-36.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-36.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-5-37.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-37.jpg" /></a>


                        </div>
                        <div class="slider-controll">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-31.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-33.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-34.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-35.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-36.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-37.jpg" alt="">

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
                                <div class="block__info__text">Ограждения из нержавейки
                                    (м/п)</div>
                                <div class="block__info__price">7 000 руб.</div>
                            </div>


                            <div class="block__info__text">Стоимость зависит от количества ступеней, ширины и длины. Ограждения от заполнения и количества метров.</div>
                            <button class="product__item-btn btn modal__form-link">УЗНАТЬ СТОИМОСТЬ отделки камнем</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="block10" class="blocks"  >
            <div class="_container">
                <h2 class="about__title title">Ограждения со стеклом

                </h2>

                <div class="block5">

                    <div class="leftBlock5">
                        <div class="slider-win">
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-5-38.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-38.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-5-39.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-39.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-5-40.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-40.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-5-41.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-41.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-5-42.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-42.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-5-43.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-43.jpg" /></a>
                            <a href="images/uploads/2021/10/1-главное-фото-1-3-30-5-44.jpg" data-fancybox="gal1"><img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-44.jpg" /></a>


                        </div>
                        <div class="slider-controll">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-38.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-39.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-40.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-41.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-42.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-43.jpg" alt="">
                            <img decoding="async" src="images/uploads/2021/10/1-главное-фото-1-3-30-5-44.jpg" alt="">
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
                                <div class="block__info__text">Ограждения со стеклом (м/п)</div>
                                <div class="block__info__price">28 000 руб.</div>
                            </div>


                            <div class="block__info__text">Стоимость зависит от количества ступеней, ширины и длины. Ограждения от заполнения и количества метров.</div>
                            <button class="product__item-btn btn modal__form-link">УЗНАТЬ СТОИМОСТЬ отделки камнем</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>--}}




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
                <div class="request__inner" style="background-image: url('images/footer_img.jpg');">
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
                    {{--                        <input class="form__input" data-mask1="" type="tel" name="phone" autocomplete="off" required="" placeholder="8 (999)-999-99-99">--}}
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






