@extends('layouts.app')

@section('content')

    {{-- Breadcrumbs --}}
    <section class="catalog-hero">
        <div class="container">
            <nav class="catalog-breadcrumbs" aria-label="Breadcrumb">
                <a href="/">Главная</a>
                <span>→</span>
                <span>Каталог</span>
            </nav>

            <div class="catalog-heading-row">
                <div>
                    <div class="catalog-title-wrapper">
                        <h1 class="catalog-title">КАТАЛОГ</h1>
                        <img
                            src="{{ Vite::asset('resources/images/decor/catalog-rays.svg') }}"
                            alt=""
                            class="catalog-title-decoration"
                        >
                    </div>

                    <p class="catalog-subtitle">
                        Выберите аквашузы для воды, пляжа, бассейна и спорта
                    </p>
                </div>

                <div class="catalog-delivery">

                    <img
                        src="{{ Vite::asset('resources/images/decor/web_shell.png') }}"
                        alt=""
                        class="catalog-delivery-shell"
                    >

                    <div class="catalog-delivery-card">

                        <img
                            src="{{ Vite::asset('resources/images/icons/delivery-truck.svg') }}"
                            alt="Доставка"
                            class="catalog-delivery-icon"
                        >

                        <div class="catalog-delivery-text">
                            <strong>Бесплатная доставка</strong>
                            <span>при заказе от 500 000 сум</span>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </section>


    {{-- Catalog --}}
    <section class="catalog-section">
        <div class="container">
            <div class="row g-4">

                {{-- Filters --}}
                <aside class="col-lg-3">
                    <div class="catalog-filters">

                        <div class="catalog-filter-section">

                            <h3 class="catalog-filter-title">
                                КАТЕГОРИИ
                            </h3>

                            <div class="catalog-filter-categories">

                                @foreach ($catalog->categories as $category)
                                    <a
                                        href="{{ $category['url'] }}"
                                        class="{{ $category['active'] ? 'active' : '' }}"
                                    >
                                        {{ $category['name'] }}
                                    </a>
                                @endforeach

                            </div>

                        </div>


                        <div class="catalog-filter-section">

                            <h3 class="catalog-filter-title">
                                РАЗМЕР
                            </h3>

                            <div class="catalog-filter-sizes">

                                @foreach ($catalog->sizes as $size)
                                    <a
                                        href="{{ $size['url'] }}"
                                        class="{{ $size['active'] ? 'active' : '' }}"
                                    >
                                        {{ $size['name'] }}
                                    </a>
                                @endforeach

                            </div>

                        </div>


                        <div class="catalog-filter-colors">

                            @foreach ($catalog->colors as $color)
                                <a
                                    href="{{ $color['url'] }}"
                                    class="catalog-filter-color {{ $color['active'] ? 'active' : '' }}"
                                    aria-label="{{ $color['name'] }}"
                                    title="{{ $color['name'] }}"
                                >
                                    <span
                                        class="catalog-filter-color-dot"
                                        style="background-color: {{ $color['hex'] }}"
                                    ></span>
                                </a>
                            @endforeach

                        </div>


                        <div class="catalog-filter-group">
                            <h3>ЦЕНА</h3>

                            <div class="catalog-price-slider">
                                <input
                                    type="range"
                                    min="100000"
                                    max="500000"
                                    value="100000"
                                >

                                <input
                                    type="range"
                                    min="100000"
                                    max="500000"
                                    value="500000"
                                >
                            </div>

                            <div class="catalog-price-values">
                                <span>от 100 000 сум</span>
                                <span>до 500 000 сум</span>
                            </div>
                        </div>

                    </div>


                    <a href="{{ route('catalog') }}" class="catalog-filter-reset">
                        Сбросить фильтры
                    </a>

                </aside>


                {{-- Products --}}
                <div class="col-lg-9">

                    <div class="catalog-products-header">
                        <p>
                            Найдено <strong>{{ $products->total() }}</strong> товаров
                        </p>

                        <form method="GET" action="{{ route('catalog') }}">
                            @if(request('category'))
                                <input
                                    type="hidden"
                                    name="category"
                                    value="{{ request('category') }}"
                                >
                            @endif

                            <select
                                name="sort"
                                onchange="this.form.submit()"
                                class="catalog-sort"
                            >
                                <option
                                    value=""
                                    @selected(!request('sort'))
                                >
                                    Популярные
                                </option>

                                <option
                                    value="newest"
                                    @selected(request('sort') === 'newest')
                                >
                                    Сначала новые
                                </option>

                                <option
                                    value="price_asc"
                                    @selected(request('sort') === 'price_asc')
                                >
                                    Сначала дешевле
                                </option>

                                <option
                                    value="price_desc"
                                    @selected(request('sort') === 'price_desc')
                                >
                                    Сначала дороже
                                </option>
                            </select>
                        </form>
                    </div>


                    <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3">

                        @foreach ($products as $product)
                            <div class="col">
                                <x-shop.product-card :product="$product" />
                            </div>
                        @endforeach



                    </div>


                    {{-- Pagination --}}
                    <div class="catalog-pagination">
                        {{ $products->links() }}
                    </div>

                </div>
            </div>
        </div>
    </section>


    {{-- Advantages --}}
    <section class="catalog-advantages">
        <div class="container">

            <div class="catalog-advantages-grid">

                <div class="catalog-advantage">
                    <i class="bi bi-truck"></i>
                    <span>
                        БЫСТРАЯ<br>
                        ДОСТАВКА
                    </span>
                </div>

                <div class="catalog-advantage">
                    <i class="bi bi-credit-card"></i>
                    <span>
                        ОПЛАТА ПРИ<br>
                        ПОЛУЧЕНИИ
                    </span>
                </div>

                <div class="catalog-advantage">
                    <i class="bi bi-arrow-repeat"></i>
                    <span>
                        ВОЗВРАТ И ОБМЕН<br>
                        В ТЕЧЕНИЕ 14 ДНЕЙ
                    </span>
                </div>

                <div class="catalog-advantage">
                    <i class="bi bi-shield-check"></i>
                    <span>
                        ТОЛЬКО ОРИГИНАЛЬНАЯ<br>
                        ПРОДУКЦИЯ
                    </span>
                </div>

                <div class="catalog-advantage">
                    <i class="bi bi-headset"></i>
                    <span>
                        ПОДДЕРЖКА<br>
                        24/7
                    </span>
                </div>

            </div>

        </div>
    </section>


    {{-- Newsletter --}}
    <section class="catalog-newsletter">
        <div class="container">

            <div class="catalog-newsletter-inner">

                <div class="catalog-newsletter-decoration">
                    🐢
                </div>

                <div class="catalog-newsletter-text">
                    <h2>
                        Оставайтесь в курсе новинок<br>
                        и акций
                    </h2>

                    <p>
                        Подпишитесь на нашу рассылку
                    </p>
                </div>

                <form class="catalog-newsletter-form">

                    <input
                        type="email"
                        placeholder="Ваш email"
                    >

                    <button type="submit">
                        Подписаться
                    </button>

                </form>

                <div class="catalog-newsletter-decoration-right">
                    ⭐
                </div>

            </div>

        </div>
    </section>

@endsection