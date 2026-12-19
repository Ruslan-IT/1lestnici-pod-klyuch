@extends('layouts.perila')

@section('content')
    <main class="main">
        <section class="perila-product">
            <div class="_container">
                <div class="perila-product__layout">
                    <div class="perila-product__gallery">
                        <div class="perila-product__main" id="perila-main" role="button" tabindex="0" aria-label="Открыть галерею">
                            @include('includes.perila-photo', [
                                'src' => asset(\App\Support\PerilaCatalog::optimized($images[0], 'large')),
                                'alt' => $title,
                                'class' => 'perila-product__main-photo',
                                'loading' => 'eager',
                                'priority' => 'high',
                            ])
                        </div>
                        @if (count($images) > 1)
                            <div class="perila-product__thumbs">
                                @foreach ($images as $index => $image)
                                    <button class="perila-product__thumb {{ $index === 0 ? 'is-active' : '' }}"
                                            type="button"
                                            data-index="{{ $index }}"
                                            data-full-src="{{ asset(\App\Support\PerilaCatalog::optimized($image, 'large')) }}"
                                            aria-label="Фото {{ $index + 1 }}">
                                        @include('includes.perila-photo', [
                                            'src' => asset(\App\Support\PerilaCatalog::optimized($image, 'thumb')),
                                            'alt' => $title . ' фото ' . ($index + 1),
                                        ])
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <div class="perila-product__info">
                        <h1>{{ $title }}</h1>
                        <div class="perila-product__price">{{ $price }}</div>
                        <button class="perila-product__btn btn modal__form-link" type="button" data-name="{{ $title }}">
                            Получить консультацию
                        </button>
                        <p style="margin-top: 1rem;">
                            <a href="{{ route('perila', ['city' => $city->id]) }}">← Ко всем ограждениям и перилам</a>
                        </p>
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

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const galleryRoot = document.querySelector('.perila-product__gallery');
            if (!galleryRoot || galleryRoot.dataset.perilaGalleryBound === '1') {
                return;
            }
            galleryRoot.dataset.perilaGalleryBound = '1';

            const images = @json(collect($images)->map(fn ($img) => asset(\App\Support\PerilaCatalog::optimized($img, 'large')))->values());
            let currentIndex = 0;
            const mainImg = document.querySelector('#perila-main .perila-photo__image');
            const thumbs = Array.prototype.slice.call(document.querySelectorAll('.perila-product__thumb'));

            function imageUrlAt(index) {
                const thumb = thumbs[index];
                if (thumb && thumb.getAttribute('data-full-src')) {
                    return thumb.getAttribute('data-full-src');
                }
                return images[index] || '';
            }

            function changeImage(index) {
                if (!mainImg || !images.length) {
                    return;
                }
                const nextIndex = Number(index);
                if (!Number.isFinite(nextIndex) || nextIndex < 0 || nextIndex >= images.length) {
                    return;
                }
                const nextSrc = imageUrlAt(nextIndex);
                if (!nextSrc) {
                    return;
                }
                currentIndex = nextIndex;
                mainImg.src = nextSrc;
                mainImg.setAttribute('src', nextSrc);
                thumbs.forEach(function (el, i) {
                    el.classList.toggle('is-active', i === currentIndex);
                });
            }

            thumbs.forEach(function (thumb) {
                thumb.addEventListener('click', function (event) {
                    event.preventDefault();
                    event.stopPropagation();
                    changeImage(Number(thumb.getAttribute('data-index') || 0));
                });
            });

            const openGallery = function () {
                if (typeof Fancybox === 'undefined' || !images.length) {
                    return;
                }
                Fancybox.show(
                    images.map(function (src) { return { src: src, caption: @json($title) }; }),
                    { startIndex: currentIndex }
                );
            };

            const main = document.getElementById('perila-main');
            if (main) {
                main.addEventListener('click', openGallery);
                main.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        openGallery();
                    }
                });
            }

            document.addEventListener('keydown', function (e) {
                if (!images.length || e.target.closest('input, textarea')) {
                    return;
                }
                if (e.key === 'ArrowRight') {
                    changeImage((currentIndex + 1) % images.length);
                }
                if (e.key === 'ArrowLeft') {
                    changeImage((currentIndex - 1 + images.length) % images.length);
                }
            });
        });
    </script>
@endsection
