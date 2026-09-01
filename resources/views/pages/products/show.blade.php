@extends('layouts.app')

@section('title')
    {{ $data->translation?->name ?? 'Товар' }} — Aquashoes.uz
@endsection

@section('description')
    {{ strip_tags($data->translation?->short_description ?? '') }}
@endsection

@section('content')
    <div class="product-page">
        <div class="container">

            {{-- =========================================================
                 Хлебные крошки
            ========================================================== --}}
            <nav class="product-breadcrumbs" aria-label="Хлебные крошки">
                <a href="{{ url('/') }}">
                    Главная
                </a>

                <span>→</span>

                <a href="{{ route('products.index') }}">
                    Каталог
                </a>

                @if ($data->category)
                    <span>→</span>
                    <span> {{ $data->category->name }} </span>
                @endif

                <span>→</span>

                <span> {{ $data->translation?->name }} </span>
            </nav>


            {{-- =========================================================
                 Основной блок товара
            ========================================================== --}}
            <section class="product-main">

                <div class="product-main__grid">

                    {{-- =================================================
                         Галерея
                    ================================================== --}}
                    <div class="product-gallery" id="product-gallery">
                        <div class="product-gallery__content">
                            {{-- Главное медиа --}}
                            <div class="product-gallery__main">
                                <div class="product-gallery__badges">
                                    <span class="product-badge product-badge--hit">
                                        ХИТ
                                    </span>
                                    @if ($data->discountPercent)
                                        <span class="product-badge product-badge--sale">
                                            -{{ $data->discountPercent }}%
                                        </span>
                                    @endif
                                </div>

                                {{-- Лупа только для фото --}}
                                <button type="button" class="product-gallery__zoom" id="product-gallery-zoom" data-bs-toggle="modal" data-bs-target="#productImageModal" aria-label="Увеличить изображение">
                                    ⌕
                                </button>

                                <div id="product-main-media">
                                    @if ($data->mainMedia)
                                        <img id="product-main-image" src="{{ asset('storage/' . $data->mainMedia['path']) }}" alt="{{ $data->translation?->name }}">

                                    @elseif ($data->videos->isNotEmpty())
                                        <video id="product-main-video" controls playsinline>
                                            <source src="{{ asset('storage/' . $data->videos->first()['path']) }}" type="video/{{ pathinfo($data->videos->first()['path'], PATHINFO_EXTENSION) }}">
                                        </video>
                                    @endif
                                </div>

                            </div>

                            {{-- Миниатюры --}}
                            <div class="product-gallery__thumbs" id="product-gallery-thumbs">
                               @foreach ($data->images as $index => $media)
                                    <button type="button" class="product-gallery__thumb {{ $index === 0 ? 'is-active' : '' }}" data-gallery-type="image" data-media-src="{{ asset('storage/' . $media['path']) }}" aria-label="Показать фотографию товара">
                                        <img src="{{ asset('storage/' . $media['path']) }}" alt="{{ $data->translation?->name }}">
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        {{-- Вкладки Фото / Видео --}}
                        @if ($data->images->isNotEmpty() || $data->videos->isNotEmpty())
                            <div class="product-gallery__tabs">
                                @if ($data->images->isNotEmpty())
                                    <button type="button" class="product-gallery__tab {{ $data->images->isNotEmpty() ? 'is-active' : '' }}" data-gallery-tab="image">
                                        Фото
                                    </button>
                                @endif

                                @if ($data->videos->isNotEmpty())
                                    <button type="button" class="product-gallery__tab {{ $data->images->isEmpty() ? 'is-active' : '' }}" data-gallery-tab="video">
                                        Видео
                                    </button>
                                @endif
                            </div>
                        @endif

                    </div>


                    {{-- =================================================
                         Bootstrap Modal
                    ================================================== --}}

                    <div class="modal fade" id="productImageModal" tabindex="-1" aria-labelledby="productImageModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-xl">
                            <div class="modal-content">
                                <div class="modal-body">
                                    <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Закрыть"></button>
                                    <img id="product-modal-image" class="product-image-modal__image" src="{{ $data->mainMedia ? asset('storage/' . $data->mainMedia['path']) : '' }}" alt="{{ $data->translation?->name }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- =================================================
                         Информация о товаре
                    ================================================== --}}

                    <div class="product-info">
                        {{-- Категория --}}
                        @if ($data->category)
                            <div class="product-info__category">
                                {{ $data->category->name }}
                            </div>
                        @endif

                        {{-- Название --}}
                        <h1 class="product-info__title">
                            {{ $data->translation?->name }}
                        </h1>

                        {{-- Рейтинг --}}
                        <div class="product-rating">
                            <div class="product-rating__stars">
                                ★★★★★
                            </div>
                            <span class="product-rating__value">
                                4.8
                            </span>
                            <span class="product-rating__reviews">
                                (128 отзывов)
                            </span>
                            <span class="product-rating__sku">
                                Код товара: {{ $data->product->id }}
                            </span>
                        </div>


                        {{-- =================================================
                             Краткое описание
                        ================================================== --}}

                        <p class="product-info__description">
                            {{ $data->translation?->short_description }}
                        </p>

                        <div class="product-info__divider"></div>

                        {{-- =================================================
                             Цены по количеству
                        ================================================== --}}

                        @if ($data->prices->isNotEmpty())

                            <div
                                class="product-current-price product-price-grid__item is-active"
                                data-min-quantity="{{ $data->prices->first()->min_quantity }}"
                                data-max-quantity="{{ $data->prices->first()->max_quantity ?? '' }}"
                                data-price="{{ $data->prices->first()->sale_price ?: $data->prices->first()->price }}"
                            >
                                <div class="product-current-price__label">
                                    Цена за пару
                                </div>

                                <div class="product-current-price__value" id="product-current-price">
                                    {{ number_format($data->prices->first()->sale_price ?: $data->prices->first()->price, 0, '.', ' ') }} сум
                                </div>
                            </div>

                            @if ($data->prices->count() > 1)
                                <hr class="product-price-divider">
                                <div class="product-wholesale-prices">
                                    <div class="product-wholesale-prices__label">
                                        При заказе:
                                    </div>
                                    @foreach ($data->prices->skip(1) as $price)
                                        <div
                                            class="product-price-grid__item product-wholesale-prices__item"
                                            data-min-quantity="{{ $price->min_quantity }}"
                                            data-max-quantity="{{ $price->max_quantity ?? '' }}"
                                            data-price="{{ $price->sale_price ?: $price->price }}"
                                        >
                                            <span class="product-wholesale-prices__quantity">
                                                @if ($price->max_quantity)
                                                    от {{ $price->min_quantity }} до {{ $price->max_quantity }} пар
                                                @else
                                                    от {{ $price->min_quantity }} пар
                                                @endif
                                            </span>
                                            <span class="product-wholesale-prices__price">
                                                {{ number_format($price->sale_price ?: $price->price, 0, '.', ' ') }} сум
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        @endif


                        {{-- =================================================
                             Цвет
                        ================================================== --}}

                        @if ($data->colors->isNotEmpty())
                            <div class="product-option">
                                <div class="product-option__label">
                                    Цвет:
                                    <strong id="selected-color-name">
                                        {{ $data->colors->first()['name'] ?? '—' }}
                                    </strong>
                                </div>

                                <div class="product-colors">
                                    @foreach ($data->colors as $index => $color)
                                        <button
                                            type="button"
                                            class="product-color {{ $index === 0 ? 'is-active' : '' }}"
                                            style="--color: {{ $color['hex'] }}"
                                            data-color-id="{{ $color['id'] }}"
                                            aria-label="{{ $color['name'] }}"
                                            title="{{ $color['name'] }}"
                                        ></button>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- =================================================
                             Размер
                        ================================================== --}}
                        <div class="product-option">
                            <div class="product-option__header">
                                <span class="product-option__label">
                                    Размер:
                                </span>
                                <a href="#" class="product-size-guide">
                                    Таблица размеров
                                </a>
                            </div>
                            <div class="product-sizes">
                                @foreach ($data->variants as $variant)
                                    <button type="button" class="product-size" data-variant-id="{{ $variant['id'] }}" data-color-id="{{ $variant['color_id'] }}" data-stock="{{ $variant['stock'] }}">
                                        {{ $variant['size'] }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        {{-- =================================================
                             Наличие
                        ================================================== --}}
                        <div class="product-stock">
                            <span class="product-stock__icon">
                                ✓
                            </span>
                            <span>
                                В наличии
                            </span>
                        </div>

                        {{-- =================================================
                             Покупка
                        ================================================== --}}
                        <div class="product-buy">
                            {{-- Количество --}}
                            <div class="product-quantity">
                                <button type="button" id="product-quantity-minus" aria-label="Уменьшить количество">
                                    −
                                </button>
                                <span id="product-quantity-value">
                                    1
                                </span>
                                <button type="button" id="product-quantity-plus" aria-label="Увеличить количество">
                                    +
                                </button>
                            </div>
                            {{-- В корзину --}}
                            <button type="button" class="product-add-to-cart">
                                <span>
                                    В корзину
                                </span>
                                <span class="product-add-to-cart__icon">
                                    🛒
                                </span>
                            </button>
                            {{-- Избранное --}}
                            <button type="button" class="product-favorite" aria-label="Добавить в избранное">
                                ♡
                            </button>
                        </div>

                    </div>

                </div>

            </section>

            {{-- =========================================================
                 Преимущества
            ========================================================== --}}
            <section class="product-benefits">
                <div class="product-benefits__grid">
                    <div class="product-benefit">
                        <span class="product-benefit__icon">
                            🚚
                        </span>
                        <span>
                            Быстрая<br>
                            доставка
                        </span>
                    </div>

                    <div class="product-benefit">
                        <span class="product-benefit__icon">
                            ▣
                        </span>
                        <span>
                            Оплата при<br>
                            получении
                        </span>
                    </div>

                    <div class="product-benefit">
                        <span class="product-benefit__icon">
                            ↻
                        </span>
                        <span>
                            Возврат и обмен<br>
                            в течение 14 дней
                        </span>
                    </div>

                    <div class="product-benefit">
                        <span class="product-benefit__icon">
                            ♢
                        </span>
                        <span>
                            Только оригинальная<br>
                            продукция
                        </span>
                    </div>

                    <div class="product-benefit">
                        <span class="product-benefit__icon">
                            ♧
                        </span>
                        <span>
                            Поддержка<br>
                            24/7
                        </span>
                    </div>
                </div>
            </section>

            {{-- =========================================================
                 Детали товара
            ========================================================== --}}
            <section class="product-details">
                <div class="product-details__wrapper">

                    {{-- =================================================
                         Вкладки
                    ================================================== --}}

                    <div class="product-details__tabs" role="tablist">
                        <button type="button" class="product-details__tab is-active" data-tab="description" role="tab">
                            Описание
                        </button>

                        <button type="button" class="product-details__tab" data-tab="characteristics" role="tab">
                            Характеристики
                        </button>

                        <button type="button" class="product-details__tab" data-tab="delivery" role="tab">
                            Доставка и оплата
                        </button>

                        <button type="button" class="product-details__tab" data-tab="reviews" role="tab">
                            Отзывы (128)
                        </button>

                        <button type="button" class="product-details__tab" data-tab="questions" role="tab">
                            Вопросы (8)
                        </button>
                    </div>

                    {{-- =================================================
                         Содержимое вкладок
                    ================================================== --}}

                    <div class="product-details__content">

                        {{-- =================================================
                             Описание
                        ================================================== --}}

                        <div class="product-details__panel is-active" data-panel="description" role="tabpanel">
                            <div class="product-details__description">
                                <h2>
                                    {{ $data->translation?->name }}
                                </h2>
                                {!! $data->translation?->description !!}
                            </div>
                        </div>

                        {{-- =================================================
                             Характеристики
                        ================================================== --}}

                        <div class="product-details__panel" data-panel="characteristics" role="tabpanel" hidden>
                            <div class="product-details__description">
                                <h2>Характеристики</h2>
                                {!! $data->translation?->characteristics !!}
                            </div>
                        </div>

                        {{-- =================================================
                             Доставка и оплата
                        ================================================== --}}

                        <div class="product-details__panel" data-panel="delivery" role="tabpanel" hidden>
                            <div class="product-details__description">
                                <h2>
                                    Доставка и оплата
                                </h2>
                                <p>
                                    Доставка осуществляется по Ташкенту.
                                </p>
                                <p>
                                    Оплата производится при получении заказа.
                                </p>
                            </div>
                        </div>

                        {{-- =================================================
                             Отзывы
                        ================================================== --}}

                        <div class="product-details__panel" data-panel="reviews" role="tabpanel" hidden>
                            <div class="product-details__description">
                                <h2>
                                    Отзывы покупателей
                                </h2>
                                <p>
                                    Здесь будут отображаться отзывы покупателей.
                                </p>
                            </div>
                        </div>

                        {{-- =================================================
                             Вопросы
                        ================================================== --}}

                        <div class="product-details__panel" data-panel="questions" role="tabpanel" hidden>
                            <div class="product-details__description">
                                <h2>
                                    Вопросы о товаре
                                </h2>
                                <p>
                                    Здесь будут отображаться вопросы покупателей.
                                </p>
                            </div>
                        </div>

                    </div>

                </div>

            </section>

            {{-- =========================================================
                Рекомендуемые товары
            ========================================================== --}}
            @if ($data->recommendations->isNotEmpty())
                <section class="product-related">
                    <div class="product-section-heading">
                        <div>
                            <div class="product-section-heading__subtitle">
                                РЕКОМЕНДУЕМ
                            </div>

                            <h2>
                                С этим товаром покупают
                            </h2>
                        </div>

                        <a href="{{ route('products.index') }}" class="product-section-heading__link">
                            Смотреть все →
                        </a>
                    </div>

                    <div class="product-related__grid">
                        @foreach ($data->recommendations as $recommendation)
                            <article class="product-card">
                                <a href="{{ route('products.show', $recommendation['slug']) }}" class="product-card__image">
                                    @if ($recommendation['image'])
                                        <img src="{{ asset('storage/' . $recommendation['image']) }}" alt="{{ $recommendation['name'] }}">
                                    @endif

                                    @if ($recommendation['discount_percent'])
                                        <span class="product-card__badge">
                                            -{{ $recommendation['discount_percent'] }}%
                                        </span>
                                    @endif
                                </a>

                                <div class="product-card__body">
                                    <h3 class="product-card__title">
                                        <a href="{{ route('products.show', $recommendation['slug']) }}">
                                            {{ $recommendation['name'] }}
                                        </a>
                                    </h3>

                                    @if ($recommendation['short_description'])
                                        <p class="product-card__description">
                                            {{ $recommendation['short_description'] }}
                                        </p>
                                    @endif

                                    <div class="product-card__bottom">
                                        @if ($recommendation['sale_price'])
                                            <div class="product-card__price">
                                                {{ number_format($recommendation['sale_price'], 0,  '.', ' ') }} сум
                                            </div>
                                            <div class="product-card__old-price">
                                                {{ number_format($recommendation['price'], 0, '.', ' ') }} сум
                                            </div>
                                        @elseif ($recommendation['price'])
                                            <div class="product-card__price">
                                                {{ number_format($recommendation['price'], 0, '.', ' ') }} сум
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif

        </div>

    </div>
@endsection