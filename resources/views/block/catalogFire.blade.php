@forelse($houses as $id => $house)

    <div class="catalog__featured__item">
        <div class="catalog__featured-galery">

            <div class="catalog__featured-main">
                <a href="{{ route('fire.item', ['id' => $id, 'city' => $city->id]) }}">
                    <img class="<?php if($id == 7) echo $class; ?>"
                        src="{{ asset('images/fire-catalog/' . $house['images'][0]) }}"
                        alt="Пожарная лестница {{ $id }}"
                        loading="lazy"
                    >
                </a>
            </div>

        </div>

        <div class="catalog__featured-content">
            <h2>{{ $house['title'] }}</h2>

            <div class="catalog__featured-prices">
                <span>{{$house['price']}}</span>
            </div>

            <button class="orderCalculation catalog__featured-button modal__form-link" data-name="{{ $house['title'] }}">
                Заявка на консультацию
            </button>
        </div>
    </div>
@empty
    <p>Ничего не найдено</p>
@endforelse
