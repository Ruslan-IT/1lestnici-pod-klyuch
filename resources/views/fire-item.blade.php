@extends('layouts.fire')


@section('content')


    <style>

        .wrapper {
            min-height: 0!important;

        }
        .container {
            max-width: 1400px;   /* или 1140 / 1320 — зависит от дизайна */
            margin: 0 auto;
            padding: 0 15px;
            width: 100%;
        }

        .product-container {
            display: grid;
            grid-template-columns: 3fr 1fr;
            gap: 30px;
            padding: 250px 0 0 0;
        }
        .product-gallery {
            position: relative;
        }

        .main-image {
            position: relative;
            cursor: pointer;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 15px;
        }

        .main-image img {
            width: 100%;
            height: 450px;
            object-fit: cover;
            transition: transform 0.3s
            ease;
        }
        .thumbnails {
            display: flex;
            gap: 10px;
            overflow-x: auto;
            padding-bottom: 10px;
            flex-wrap: wrap;
        }

        .thumbnail {
            flex: 0 0 80px;
            height: 80px;
            cursor: pointer;
            border-radius: 4px;
            overflow: hidden;
            border: 2px solid transparent;
            transition: all 0.3s
            ease;
        }
        .thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .product-info h2 {
            margin: 0 0 30px 0;

        }
        .h4, h4 {
            font-size: 1.5rem;
        }

        .params{
            display: flex;
        }
        .params-item{
            margin: 10px;
            font-size: 30px;
            font-weight: bold;
        }
        .price-block {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
        }

        .order-btn {
            color: #fff;
            background-color: #F4733B;
            border-radius: 15px;
            display: flex;
            width: 60%;
            justify-content: center;
            height: 40px;
            align-items: center;
            border: none;
        }
        .order-btn {
            width: 100%;
        }

        button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }



        /* =====================
       <= 1200px
    ===================== */
        @media (max-width: 1200px) {
            .container {
                max-width: 100%;
            }

            .product-container {
                grid-template-columns: 2fr 1fr;
                gap: 20px;

            }

            .main-image img {
                height: 380px;
            }
        }

        /* =====================
           <= 992px (планшеты)
        ===================== */
        @media (max-width: 992px) {
            .product-container {
                grid-template-columns: 1fr;

            }

            .product-gallery {
                order: 1;
            }

            .product-info {
                order: 2;
            }

            .main-image img {
                height: 320px;
            }

            .thumbnails {
                justify-content: center;
            }

            .order-btn {
                width: 100%;
            }
        }

        /* =====================
           <= 576px (мобильные)
        ===================== */
        @media (max-width: 576px) {
            .product-container {
                padding-top: 200px;
                gap: 20px;
            }

            .main-image img {
                height: 240px;
            }

            .thumbnail {
                flex: 0 0 60px;
                height: 60px;
            }

            .product-info h2 {
                font-size: 1.4rem;
                margin-bottom: 20px;
            }

            .price-block {
                padding: 20px;
            }

            .price {
                font-size: 1.2rem;
                font-weight: bold;
            }

            .order-btn {
                height: 45px;
                font-size: 16px;
            }
        }


    </style>
    <main class="main">

        <div class="container">

            <div class="product-container">
                <div class="product-gallery">
                    <div class="main-image">
                        <div class="main-image">
                            <img
                                id="main-image"
                                src="{{ asset('images/fire-catalog/' . $images[0]) }}"
                                alt="{{ $title }}"
                                onclick="openGallery()"
                            >
                        </div>
                        <div style="display:none">
                            @foreach($images as $img)
                                <a href="{{ asset('images/fire-catalog/' . $img) }}"
                                   data-fancybox="gallery"></a>
                            @endforeach
                        </div>
                    </div>

                    <div class="thumbnails">

                        @foreach($images as $index => $img)
                            <div class="thumbnail {{ $index === 0 ? 'active' : '' }}"
                                 onclick="changeImage({{ $index }})">
                                <img src="{{ asset('images/fire-catalog/' . $img) }}">
                            </div>
                        @endforeach

                    </div>
                </div>

                <div class="product-info">
                    <h2>{{ $title }}</h2>

                    <p>
                        {{ $desc }}
                    </p>

                    <div class="price-block">
                        <div class="price">{{ $price }}</div>
                    </div>

                    <div class="order-form">
                        <button class="order-btn orderCalculation modal__form-link"
                                data-name="{{ $title }}">
                            Получить консультацию
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>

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
                            <li class="select__item" data-city-id="{{ $cityg->id }}">
                                {{ $cityg->name }}
                            </li>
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
@endsection

<script>
    const images = @json(
        collect($images)->map(fn($img) => asset('images/fire-catalog/' . $img))
    );
</script>
<script>
    let currentIndex = 0;

    function changeImage(index) {
        currentIndex = index;
        document.getElementById('main-image').src = images[index];

        document.querySelectorAll('.thumbnail').forEach((el, i) => {
            el.classList.toggle('active', i === index);
        });
    }

    // Открытие Fancybox с текущего изображения
    function openGallery() {
        Fancybox.show(
            images.map(src => ({ src })),
            { startIndex: currentIndex }
        );
    }

    // стрелки
    document.addEventListener('keydown', e => {
        if (e.key === 'ArrowRight') {
            changeImage((currentIndex + 1) % images.length);
        }
        if (e.key === 'ArrowLeft') {
            changeImage((currentIndex - 1 + images.length) % images.length);
        }
    });
</script>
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


