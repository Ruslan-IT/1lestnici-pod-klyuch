<footer class="footer">
    <div class="_container">
        <div class="footer__inner">
            <div class="logo2">
                <a class="logo__link" href="{{ route('index', ['city' => $city->id]) }}">
                    <img class="logo__link-img" src="/images/uploads/2021/09/photo_2021-09-14_13-57-12.jpg" alt="logo">
                </a>

               <div class="city__block">
                   <span class="footer__subtitle">Изготовление

                       {{ $pages }}

                       на заказ в {{ $city->nominative_name }}
                   </span >
               </div>
            </div>

            <a class="footer__mail" href="mailto:M89506175400@yandex.ru">M89506175400@yandex.ru</a>
          <div class="footerIcon">


            @if ($city->id == 5)
                <a class="footer__phone" href="tel:+79506175400">8 (950) 617-54-00</a>
            @else
                <a class="footer__phone" href="tel:+{{ $city->citySetting->phone_number1_link }}">{{ $city->citySetting->phone_number1 }}</a>
            @endif
          </div>
            <div class="footer__socials">
                <a class="footer__socials-link" href="https://dzen.ru/lestnicimt" target="_blank">
                    <img class="footer__socials-icon" src="/images/footer/yandex.svg" alt="">
                </a>
                <a class="footer__socials-link" href="https://vk.com/lestnicimt" target="_blank">
                    <img class="footer__socials-icon" src="/images/footer/vk.svg" alt="">
                </a>
                <a class="footer__socials-link" href="https://www.instagram.com/lestnicimt/" target="_blank">
                    <img class="footer__socials-icon" src="/images/footer/instagram.svg" alt="">
                </a>
              <a class="footer-telegram" href="https://t.me/+79506175400">
                <p class="footertgIcon" aria-hidden="true" style="position:static;">
                </p>
              </a>
              @include('includes.max-link', ['variant' => 'footer'])
            </div>
            <div>

            </div>
        </div>
    </div>
</footer>


<section class="modal modal-form" style="background-color: rgba(128, 128, 128, 0.5);">
    <div class="_container">
        <div class="modal__inner">
            {{--                    <button class="modal__btn">--}}
            {{--                    </button>--}}
            <p class="modal__text" style="margin-bottom: 2rem;">Позвонить нам бесплатно</p>

            <form class="request__form-block form" action="{{ route('send') }}" method="post">
                @csrf
                <input type="text" hidden name="city_id" value="{{ $city->id }}">

                <input class="form__input" id="product-name-input" type="hidden" name="forma_name" value="">

                <input class="form__input" type="text" name="name" autocomplete="off" required="" placeholder="Имя" value="">
                <input class="form__input" data-mask1="" type="tel" name="phone" autocomplete="off" required="" placeholder="8(999)-999-99-99">
                <label class="form__label">
                    <input class="form__checkbox" type="checkbox" required="" name="check" value="Даю согласие">
                    <span class="form__checkbox-style"></span>
                    Согласен с <a href="/user_agreement" target="_blank" style="text-decoration: underline;">
                        политикой конфиденциальности
                    </a>
                </label>
                <button class="form__btn btn open-modal" type="submit">Отправить</button>
            </form>


        </div>
    </div>
</section>





<a class="header__info-link phone__link-media" href="tel:{{ $city->citySetting->phone_number1_link }}">📞 Позвонить</a>
<script src="/js/jquery-3.7.1.min.js"></script>
<script src="/js/slick.min.js"></script>
<script src="/js/fancybox.umd.js"></script>




<script>
    $('.slider-win').slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        asNavFor: '.slider-controll',
        arrows: false,
        dots: false,
        infinite: true,
        focusOnSelect: true,
        fade: true,
        cssEase: 'linear',

    });

    $('.slider-controll').slick({
        slidesToShow: 3,
        slidesToScroll: 1,
        arrows: false,
        vertical: false,
        dots: false,
        infinite: true,
        asNavFor: '.slider-win',
        focusOnSelect: true,
        centerMode: false,
        variableWidth: true
    });



</script>

<script src="/js/integrations/amocrm/amocrm-forms.js"></script>
<script defer src="/js/main.js?v=1.1"></script>
<script type="application/json" id="phone-digits-old">@json($errors->has('phone') ? (string) old('phone') : '')</script>
<script defer src="/js/phone-digits.js"></script>


<script>

    Fancybox.bind("[data-fancybox]", {
        // Your custom options
    });


    //modal modal-form modal--active
   /* $('.modal__form-link').click(function(){
        $('.modal-form').toggleClass('modal--active');
    });*/

   /* $(document).on('click', function(e) {
        // Проверяем, был ли клик вне модального окна
        if ($(e.target).closest('.modal__inner').length === 0 &&
            $(e.target).closest('.modal__form-link').length === 0) {
            // Удаляем класс modal--active у модального окна
            $('.modal').removeClass('modal--active');
        }
    });*/

    //
    $('.modal__form-link').on('click',  function (e) {


        // Находим ближайший блок карточки товара
        var cardBlock = $(this).closest('.blocks');

        // Ищем заголовок товара внутри этого блока
        var productTitle = cardBlock.find('.about__title:not(.title)').text();

        if(productTitle === ''){
             productTitle = cardBlock.find('h3').text();
        }
        if(productTitle === ''){
            productTitle = cardBlock.find('h2').text();
        }


        $('#product-name-input').val(productTitle);

    });





</script>

@include('cookie')


