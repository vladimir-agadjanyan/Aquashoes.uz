@extends('layouts.app')

@section('content')

    <main class="product-page">

        {{-- Breadcrumbs --}}
        <div class="container">
            <nav class="product-breadcrumbs" aria-label="Хлебные крошки">

                <a href="#">
                    Главная
                </a>

                <span>→</span>

                <a href="#">
                    Каталог
                </a>

                <span>→</span>

                <a href="#">
                    Для мужчин
                </a>

                <span>→</span>

                <span>
                    Аквашузы AquaPro
                </span>

            </nav>
        </div>


        {{-- Основной блок товара --}}
        <section class="product-main">

            <div class="container">

                <div class="product-main__grid">

                    {{-- Галерея товара --}}
                    <div class="product-gallery">

                        {{-- Главное изображение --}}
                        <div class="product-gallery__main">

                            <div class="product-gallery__badges">

                                <span class="product-badge product-badge--hit">
                                    ХИТ
                                </span>

                                <span class="product-badge product-badge--sale">
                                    -15%
                                </span>

                            </div>


                            <button
                                type="button"
                                class="product-gallery__zoom"
                                aria-label="Увеличить изображение"
                            >
                                ⌕
                            </button>


                            <img
                                src="{{ asset('storage/products/1/blue-1.png') }}"
                                alt="Аквашузы AquaPro"
                            >

                        </div>


                        {{-- Миниатюры --}}
                        <div class="product-gallery__thumbs">

                            <button
                                type="button"
                                class="product-gallery__thumb is-active"
                            >
                                <img
                                    src="{{ asset('storage/products/1/blue-1.png') }}"
                                    alt="Аквашузы AquaPro"
                                >
                            </button>


                            <button
                                type="button"
                                class="product-gallery__thumb"
                            >
                                <img
                                    src="{{ asset('storage/products/1/blue-2.png') }}"
                                    alt="Аквашузы AquaPro"
                                >
                            </button>


                            <button
                                type="button"
                                class="product-gallery__thumb"
                            >
                                <img
                                    src="{{ asset('storage/products/1/blus-3.png') }}"
                                    alt="Аквашузы AquaPro"
                                >
                            </button>

                        </div>

                    </div>


                    {{-- Информация о товаре --}}
                    <div class="product-info">

                        {{-- Категория --}}
                        <div class="product-info__category">
                            Мужские модели
                        </div>


                        {{-- Название --}}
                        <h1 class="product-info__title">
                            Аквашузы AquaPro
                            <br>
                            для мужчин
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
                                Код товара: 10234
                            </span>

                        </div>


                        {{-- Краткое описание --}}
                        <p class="product-info__description">
                            Лёгкие и удобные аквашузы для воды, пляжа и спорта.
                            Обеспечивают защиту стопы, быстро сохнут и не скользят.
                        </p>


                        <div class="product-info__divider"></div>


                        {{-- Цена --}}
                        <div class="product-price">

                            <span class="product-price__current">
                                269 000 сум
                            </span>

                            <span class="product-price__old">
                                319 000 сум
                            </span>

                            <span class="product-price__discount">
                                -15%
                            </span>

                        </div>


                        {{-- Цвет --}}
                        <div class="product-option">

                            <div class="product-option__label">
                                Цвет:
                                <strong>
                                    Синий
                                </strong>
                            </div>


                            <div class="product-colors">

                                <button
                                    type="button"
                                    class="product-color is-active"
                                    style="--color: #08758a"
                                    aria-label="Синий"
                                ></button>


                                <button
                                    type="button"
                                    class="product-color"
                                    style="--color: #087ab5"
                                    aria-label="Голубой"
                                ></button>


                                <button
                                    type="button"
                                    class="product-color"
                                    style="--color: #a7a9aa"
                                    aria-label="Серый"
                                ></button>


                                <button
                                    type="button"
                                    class="product-color"
                                    style="--color: #050505"
                                    aria-label="Чёрный"
                                ></button>

                            </div>

                        </div>


                        {{-- Размер --}}
                        <div class="product-option">

                            <div class="product-option__header">

                                <span class="product-option__label">
                                    Размер:
                                </span>

                                <a
                                    href="#"
                                    class="product-size-guide"
                                >
                                    Таблица размеров
                                </a>

                            </div>


                            <div class="product-sizes">

                                <button
                                    type="button"
                                    class="product-size"
                                >
                                    40
                                </button>


                                <button
                                    type="button"
                                    class="product-size"
                                >
                                    41
                                </button>


                                <button
                                    type="button"
                                    class="product-size is-active"
                                >
                                    42
                                </button>


                                <button
                                    type="button"
                                    class="product-size"
                                >
                                    43
                                </button>


                                <button
                                    type="button"
                                    class="product-size"
                                >
                                    44
                                </button>


                                <button
                                    type="button"
                                    class="product-size"
                                >
                                    45
                                </button>

                            </div>

                        </div>


                        {{-- Наличие --}}
                        <div class="product-stock">

                            <span class="product-stock__icon">
                                ✓
                            </span>

                            <span>
                                В наличии
                            </span>

                        </div>


                        {{-- Покупка --}}
                        <div class="product-buy">

                            {{-- Количество --}}
                            <div class="product-quantity">

                                <button
                                    type="button"
                                    aria-label="Уменьшить количество"
                                >
                                    −
                                </button>


                                <span>
                                    1
                                </span>


                                <button
                                    type="button"
                                    aria-label="Увеличить количество"
                                >
                                    +
                                </button>

                            </div>


                            {{-- В корзину --}}
                            <button
                                type="button"
                                class="product-add-to-cart"
                            >

                                <span>
                                    В корзину
                                </span>

                                <span class="product-add-to-cart__icon">
                                    🛒
                                </span>

                            </button>


                            {{-- Избранное --}}
                            <button
                                type="button"
                                class="product-favorite"
                                aria-label="Добавить в избранное"
                            >
                                ♡
                            </button>

                        </div>

                    </div>

                </div>

            </div>

        </section>


        {{-- Преимущества --}}
        <section class="product-benefits">

            <div class="container">

                <div class="product-benefits__grid">

                    <div class="product-benefit">

                        <span class="product-benefit__icon">
                            🚚
                        </span>

                        <span>
                            Быстрая
                            <br>
                            доставка
                        </span>

                    </div>


                    <div class="product-benefit">

                        <span class="product-benefit__icon">
                            ▣
                        </span>

                        <span>
                            Оплата при
                            <br>
                            получении
                        </span>

                    </div>


                    <div class="product-benefit">

                        <span class="product-benefit__icon">
                            ↻
                        </span>

                        <span>
                            Возврат и обмен
                            <br>
                            в течение 14 дней
                        </span>

                    </div>


                    <div class="product-benefit">

                        <span class="product-benefit__icon">
                            ♢
                        </span>

                        <span>
                            Только оригинальная
                            <br>
                            продукция
                        </span>

                    </div>


                    <div class="product-benefit">

                        <span class="product-benefit__icon">
                            ♧
                        </span>

                        <span>
                            Поддержка
                            <br>
                            24/7
                        </span>

                    </div>

                </div>

            </div>

        </section>


        {{-- Дополнительная информация --}}
        <section class="product-details">

            <div class="container">

                <div class="product-details__tabs">

                    <button
                        type="button"
                        class="product-details__tab is-active"
                    >
                        Описание
                    </button>

                    <button
                        type="button"
                        class="product-details__tab"
                    >
                        Характеристики
                    </button>

                    <button
                        type="button"
                        class="product-details__tab"
                    >
                        Доставка и оплата
                    </button>

                    <button
                        type="button"
                        class="product-details__tab"
                    >
                        Отзывы
                    </button>

                    <button
                        type="button"
                        class="product-details__tab"
                    >
                        Вопросы
                    </button>

                </div>


                <div class="product-details__content">

                    <div class="product-details__description">

                        <h2>
                            Аквашузы AquaPro
                        </h2>

                        <p>
                            Лёгкие и удобные аквашузы AquaPro предназначены
                            для плавания, пляжа, активного отдыха и занятий
                            водными видами спорта.
                        </p>

                        <p>
                            Эластичный материал обеспечивает комфортную посадку
                            по ноге, а специальная подошва защищает стопу
                            от острых камней и других поверхностей.
                        </p>

                    </div>

                </div>

            </div>

        </section>


        {{-- С этим товаром покупают --}}
        <section class="product-related">

            <div class="container">

                <div class="product-section-heading">

                    <div>
                        <span class="product-section-heading__subtitle">
                            Рекомендуем
                        </span>

                        <h2>
                            С этим товаром покупают
                        </h2>
                    </div>


                    <a
                        href="#"
                        class="product-section-heading__link"
                    >
                        Смотреть все
                    </a>

                </div>


                <div class="product-related__grid">

                    {{-- Товар 1 --}}
                    <article class="product-card">

                        <div class="product-card__image">

                            <span class="product-card__badge">
                                ХИТ
                            </span>

                            <img
                                src="{{ asset('storage/products/1/blue-1.png') }}"
                                alt="Аквашузы"
                            >

                        </div>


                        <div class="product-card__body">

                            <h3 class="product-card__title">
                                Аквашузы AquaPro
                            </h3>

                            <div class="product-card__price">
                                269 000 сум
                            </div>

                        </div>

                    </article>


                    {{-- Товар 2 --}}
                    <article class="product-card">

                        <div class="product-card__image">

                            <img
                                src="{{ asset('storage/products/1/blue-2.png') }}"
                                alt="Аквашузы"
                            >

                        </div>


                        <div class="product-card__body">

                            <h3 class="product-card__title">
                                AquaSport
                            </h3>

                            <div class="product-card__price">
                                289 000 сум
                            </div>

                        </div>

                    </article>


                    {{-- Товар 3 --}}
                    <article class="product-card">

                        <div class="product-card__image">

                            <img
                                src="{{ asset('storage/products/1/gray-1.png') }}"
                                alt="Аквашузы"
                            >

                        </div>


                        <div class="product-card__body">

                            <h3 class="product-card__title">
                                AquaWave
                            </h3>

                            <div class="product-card__price">
                                299 000 сум
                            </div>

                        </div>

                    </article>


                    {{-- Товар 4 --}}
                    <article class="product-card">

                        <div class="product-card__image">

                            <img
                                src="{{ asset('storage/products/1/pink-1.png') }}"
                                alt="Аквашузы"
                            >

                        </div>


                        <div class="product-card__body">

                            <h3 class="product-card__title">
                                AquaBeach
                            </h3>

                            <div class="product-card__price">
                                249 000 сум
                            </div>

                        </div>

                    </article>

                </div>

            </div>

        </section>

    </main>

@endsection