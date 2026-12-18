<header class="header" >
    <div class="" >
        <div class="header__inner" >
            <div class="header__top" >
                <div class="logo" >
                    <a class="logo__link" href="{{ route('index', ['city' => $city->id]) }}">
                        <img class="logo__link-img" src="/images/uploads/2021/09/photo_2021-09-14_13-57-12.jpg" alt="logo">
                    </a>
                    <button class="logo__btn-city" type="button">{{ $city->name }}</button>
                </div>

                <div class="header__info" data-da=".menu__list,660,10" >
                    <a class="header__info-mail" href="mailto:M89506175400@yandex.ru" data-da=".menu__list,1140,8">M89506175400@yandex.ru</a>

                    <div class="telegramIcon">

                        @include('includes.max-link', ['variant' => 'header'])

                      <a class="header-telegram" href="https://t.me/+79506175400">
                        <p class="headertgIcon" aria-hidden="true">

                        </p>
                        </a>
                        <a class="header__socials-link" href="https://vk.com/lestnicimt" target="_blank" style="margin-left: 10px;">
                        <i class="fab fa-vk  " style="color: #41a2ef; font-size:30px;"></i>
                </a>
              </div>
                    <div class="header__info-contacts header__contacts" data-da=".menu__list,1140,9" >
                        @if ($city->id == 5)
                            <a class="header__contacts-phone" href="tel:+79506175400">8 (950) 617-54-00</a>
                        @else
                            <a class="header__contacts-phone" href="tel:{{ $city->citySetting->phone_number1_link }}">{{ $city->citySetting->phone_number1 }}</a>
                        @endif
                        <span class="header__contacts-schedule" >пн-вс с 8:00 до 21:00</span>
                    </div>
                    <button data-name="Верхняя форма" class="header__info-link modal__form-link">

                        Заказать звонок
                    </button>
                </div>
                <button class="header__btn-menu" type="button" >
                    <span class="header__btn-line" ></span>
                </button>
                <div class="header__infoblock">
                        @if ($city->id == 5)
                            @include('includes.max-link', ['variant' => 'header'])
                            <a href="https://wa.me/+79506175400" target="_blank"><p class="whatsappIcon"></p></a>
                            <a class="header__contacts-phone" href="tel:+79506175400">8 (950) 617-54-00</a>
                        @else
                      <div class="headerBurgicon" style="display:flex; align-items: center;">
                          @include('includes.max-link', ['variant' => 'header'])
                            <a href="https://t.me/+79506175400">
                              <p class="headertgIcon"aria-hidden="true"></p>
                      </a>
                      <a class="header__socials-link" href="https://vk.com/lestnicimt" target="_blank" style="margin-left: 5px; margin-right: 10px; margin-top: 3px;">
                        <i class="fab fa-vk  " style="color: #74C0FC; font-size:25px;"></i>
                </a>
                            <a class="header__contacts-phone" href="tel:{{ $city->citySetting->phone_number1_link }}">{{ $city->citySetting->phone_number1 }}</a>
                        @endif
                    </div>


                </div>

            </div>
            <div class="header__bottom" >
                <nav class="menu" >
                    <ul class="menu__list" >
                        <li class="menu__list-item hidden__item-city" >
                            <button class="logo__btn-city" type="button">{{ $city->name }}</button>
                        </li>
                        <li class="menu__list-item" >
                            <a class="menu__list-link <? if($pages === 'лестницы') echo 'active' ?>" href="{{ route('index', ['city' => $city->id]) }}#block1">Лестницы на металле</a>
                        </li>
                         <li class="menu__list-item" >
                            <a class="menu__list-link <? if($pages === 'пожарные лестницы') echo 'active' ?>" href="{{ route('fire', ['city' => $city->id]) }}">Пожарные лестницы</a>
                        </li>

                        <li class="menu__list-item" >
                            <a class="menu__list-link modal__form-link" href="#">Уличные лестницы</a>
                        </li>
                        <li class="menu__list-item" >
                            <a class="menu__list-link <? if($pages === 'антресольный этаж') echo 'active' ?>" href="{{ route('mezzaninearea', ['city' => $city->id]) }}">Антресольный этаж  </a>
                        </li>
                        <li class="menu__list-item" >
                            <a class="menu__list-link <? if($pages === 'деревянные лестницы') echo 'active' ?>" href="{{ route('wood', ['city' => $city->id]) }}">Деревянные лестницы  </a>
                        </li>
                        <li class="menu__list-item" >
                            <a class="menu__list-link <? if($pages === 'ограждения и перила') echo 'active' ?>" href="{{ route('perila', ['city' => $city->id]) }}">Ограждения и перила    </a>
                        </li>
                        <li class="menu__list-item" >
                            <a class="menu__list-link <? if($pages === 'винтовые лестницы') echo 'active' ?>" href="{{ route('spiral', ['city' => $city->id]) }}">Винтовая лестница  </a>
                        </li>
                         <li class="menu__list-item" >
                            <a class="menu__list-link <? if($pages === 'отделка лестниц') echo 'active' ?>" href="{{ route('otdelka', ['city' => $city->id]) }}">Отделка лестниц </a>
                        </li>
                        <li class="menu__list-item" >
                            <a class="menu__list-link <? if($pages === 'консольные-парящие лестницы') echo 'active' ?>" href="{{ route('floating', ['city' => $city->id]) }}">Парящая лестница </a>
                        </li>

                        <li class="menu__list-item" >
                            <a class="menu__list-link " href="#contacts">Контакты</a>
                        </li>

                        <li class="menu__list-item" >

                            <a class="header__contacts-phone" href="tel:+79506175400">8 (950) 617-54-00</a>
                        </li>




                    </ul>
                </nav>
            </div>
        </div>
    </div>
</header>
