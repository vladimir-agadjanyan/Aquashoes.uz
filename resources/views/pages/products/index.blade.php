@extends('layouts.app')

@section('content')

    {{-- Breadcrumbs --}}
    <section class="products-hero">
        <div class="container">
            <nav class="products-breadcrumbs" aria-label="Breadcrumb">
                <a href="/">Главная</a>
                <span>→</span>
                <span>Каталог</span>
            </nav>

            <div class="products-heading-row">
                <div>
                    <div class="products-title-wrapper">
                        <h1 class="products-title">КАТАЛОГ</h1>
                        <img src="{{ Vite::asset('resources/images/decor/products-rays.svg') }}" class="products-title-decoration" alt="">
                    </div>

                    <p class="products-subtitle">
                        Выберите аквашузы для воды, пляжа, бассейна и спорта
                    </p>
                </div>

                <div class="products-delivery">
                    <img src="{{ Vite::asset('resources/images/decor/web_shell.png') }}" class="products-delivery-shell"  alt="">

                    <div class="products-delivery-card">
                        <img src="{{ Vite::asset('resources/images/icons/delivery-truck.svg') }}"  class="products-delivery-icon" alt="Доставка">

                        <div class="products-delivery-text">
                            <strong>Бесплатная доставка</strong>
                            <span>при заказе от 500 000 сум</span>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Products --}}
    <section class="products-section">
        <div class="container">
            <div class="row g-4">
                {{-- Filters --}}
                <aside class="col-lg-3">
                    <div class="products-filters">
                        <div class="products-filter-section">
                            <h3 class="products-filter-title">
                                КАТЕГОРИИ
                            </h3>
                            <div class="products-filter-categories">
                                @foreach ($productsView->categories as $category)
                                    <a href="{{ $category['url'] }}" class="{{ $category['active'] ? 'active' : '' }}">
                                        {{ $category['name'] }}
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <div class="products-filter-section my-2">
                            <h3 class="products-filter-title">
                                РАЗМЕР
                            </h3>
                            <div class="products-filter-sizes">
                                @foreach ($productsView->sizes as $size)
                                    <a href="{{ $size['url'] }}" class="{{ $size['active'] ? 'active' : '' }}">
                                        {{ $size['name'] }}
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <div class="products-filter-colors mb-3">
                            @foreach ($productsView->colors as $color)
                                <a
                                    href="{{ $color['url'] }}"
                                    class="products-filter-color {{ $color['active'] ? 'active' : '' }}"
                                    aria-label="{{ $color['name'] }}"
                                    title="{{ $color['name'] }}"
                                >
                                    <span
                                        class="products-filter-color-dot"
                                        style="background-color: {{ $color['hex'] }}"
                                    ></span>
                                </a>
                            @endforeach
                        </div>

                        <div class="products-filter-group">
                            <h3>ЦЕНА</h3>

                            <div class="products-price-slider">
                                <input type="range" min="100000" max="500000" value="100000">
                                <input type="range" min="100000" max="500000" value="500000">
                            </div>

                            <div class="products-price-values">
                                <span>от 100 000 сум</span>
                                <span>до 500 000 сум</span>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('products.index') }}" class="products-filter-reset">
                        Сбросить фильтры
                    </a>

                </aside>
                {{-- Products --}}
                <div class="col-lg-9">

                    <div class="products-products-header">
                        <p>
                            Найдено <strong>{{ $products->total() }}</strong> товаров
                        </p>

                        <form method="GET" action="{{ route('products.index') }}">
                            @if(request('category'))
                                <input type="hidden" name="category" value="{{ request('category') }}" >
                            @endif

                            <select name="sort" onchange="this.form.submit()" class="products-sort">
                                <option value="" @selected(!request('sort'))>
                                    Популярные
                                </option>

                                <option value="newest" @selected(request('sort') === 'newest')>
                                    Сначала новые
                                </option>

                                <option value="price_asc" @selected(request('sort') === 'price_asc')>
                                    Сначала дешевле
                                </option>

                                <option value="price_desc" @selected(request('sort') === 'price_desc')>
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
                    <div class="products-pagination">
                        {{ $products->links() }}
                    </div>

                </div>
            </div>
        </div>
    </section>

    {{-- Advantages --}}
    <section class="products-advantages">
        <div class="container">
            <div class="products-advantages-grid">
                <div class="products-advantage">
                    <i class="bi bi-truck"></i>
                    <span>
                        БЫСТРАЯ<br>
                        ДОСТАВКА
                    </span>
                </div>

                <div class="products-advantage">
                    <i class="bi bi-credit-card"></i>
                    <span>
                        ОПЛАТА ПРИ<br>
                        ПОЛУЧЕНИИ
                    </span>
                </div>

                <div class="products-advantage">
                    <i class="bi bi-arrow-repeat"></i>
                    <span>
                        ВОЗВРАТ И ОБМЕН<br>
                        В ТЕЧЕНИЕ 14 ДНЕЙ
                    </span>
                </div>

                <div class="products-advantage">
                    <i class="bi bi-shield-check"></i>
                    <span>
                        ТОЛЬКО ОРИГИНАЛЬНАЯ<br>
                        ПРОДУКЦИЯ
                    </span>
                </div>

                <div class="products-advantage">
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
    <section class="products-newsletter">
        <div class="container">
            <div class="products-newsletter-inner">
                <div class="products-newsletter-decoration">
                    🐢
                </div>

                <div class="products-newsletter-text">
                    <h2>
                        Оставайтесь в курсе новинок<br>
                        и акций
                    </h2>

                    <p>
                        Подпишитесь на нашу рассылку
                    </p>
                </div>

                <form class="products-newsletter-form">
                    <input type="email"  placeholder="Ваш email">

                    <button type="submit">
                        Подписаться
                    </button>
                </form>

                <div class="products-newsletter-decoration-right">
                    ⭐
                </div>
            </div>
        </div>
    </section>

@endsection