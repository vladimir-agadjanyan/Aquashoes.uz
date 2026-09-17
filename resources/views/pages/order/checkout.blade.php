@extends('layouts.app')

@section('title', 'Оформление заказа — Aquashoes.uz')

@section('description', 'Оформление заказа в интернет-магазине Aquashoes.uz.')

@section('content')

    <section class="checkout-page">

        <div class="container">

            {{-- Хлебные крошки --}}
            <nav
                class="checkout-page__breadcrumbs"
                aria-label="Хлебные крошки"
            >
                <a href="{{ route('products.index') }}">
                    Каталог
                </a>

                <i class="bi bi-chevron-right"></i>

                <a href="{{ route('cart.index') }}">
                    Корзина
                </a>

                <i class="bi bi-chevron-right"></i>

                <span>
                    Оформление заказа
                </span>
            </nav>


            {{-- Заголовок --}}
            <header class="checkout-page__header">

                <div>

                    <h1 class="checkout-page__title">
                        ОФОРМЛЕНИЕ ЗАКАЗА
                    </h1>

                    <p class="checkout-page__subtitle">
                        Заполните данные для оформления заказа
                    </p>

                </div>


                {{-- Декоративные элементы --}}
                <div
                    class="checkout-page__decoration"
                    aria-hidden="true"
                >

                    <img
                        src="{{ Vite::asset('resources/images/decor/shell_web.png') }}"
                        alt=""
                        class="checkout-page__shell"
                    >

                    <img
                        src="{{ Vite::asset('resources/images/decor/star.png') }}"
                        alt=""
                        class="checkout-page__starfish"
                    >

                </div>

            </header>


            @if (! $cart || empty($cart->items))

                {{-- Пустая корзина --}}
                <div class="checkout-empty">

                    <div class="checkout-empty__icon">
                        <i class="bi bi-cart3"></i>
                    </div>

                    <h2>
                        Корзина пуста
                    </h2>

                    <p>
                        Добавьте товары в корзину, чтобы оформить заказ.
                    </p>

                    <a
                        href="{{ route('products.index') }}"
                        class="checkout-empty__button"
                    >
                        Перейти к товарам

                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

            @else

                <form
                    action="{{ route('checkout.store') }}"
                    method="POST"
                    class="checkout-layout"
                >

                    @csrf


                    {{-- =========================================
                         Форма покупателя
                    ========================================== --}}
                    <div class="checkout-form">

                        <div class="checkout-card">

                            <div class="checkout-card__body">

                                {{-- Данные покупателя --}}
                                <h2 class="checkout-card__title checkout-card__title--with-icon">

                                    <i class="bi bi-person"></i>

                                    <span>
                                        Данные покупателя
                                    </span>

                                </h2>


                                {{-- Имя --}}
                                <div class="checkout-field">

                                    <label
                                        for="customer_name"
                                        class="checkout-field__label"
                                    >
                                        Имя
                                        <span class="checkout-required">*</span>
                                    </label>


                                    <div class="checkout-field__input-wrapper">

                                        <i class="bi bi-person checkout-field__icon"></i>

                                        <input
                                            type="text"
                                            id="customer_name"
                                            name="customer_name"
                                            class="checkout-field__input @error('customer_name') is-invalid @enderror"
                                            value="{{ old('customer_name', $user->name) }}"
                                            placeholder="Иван Петров"
                                            autocomplete="name"
                                            required
                                        >

                                    </div>


                                    @error('customer_name')

                                        <div class="checkout-field__error">
                                            {{ $message }}
                                        </div>

                                    @enderror

                                </div>


                                {{-- Телефон --}}
                                <div class="checkout-field">

                                    <label
                                        for="customer_phone"
                                        class="checkout-field__label"
                                    >
                                        Телефон
                                        <span class="checkout-required">*</span>
                                    </label>


                                    <div class="checkout-field__input-wrapper">

                                        <i class="bi bi-telephone checkout-field__icon"></i>

                                        <input
                                            type="tel"
                                            id="customer_phone"
                                            name="customer_phone"
                                            class="checkout-field__input @error('customer_phone') is-invalid @enderror"
                                            value="{{ old('customer_phone', $user->phone) }}"
                                            placeholder="+998 90 123 45 67"
                                            autocomplete="tel"
                                            required
                                        >

                                    </div>


                                    @error('customer_phone')

                                        <div class="checkout-field__error">
                                            {{ $message }}
                                        </div>

                                    @enderror

                                </div>


                                {{-- Email --}}
                                <div class="checkout-field">

                                    <label
                                        for="customer_email"
                                        class="checkout-field__label"
                                    >
                                        Email
                                        <span>
                                            (необязательно)
                                        </span>
                                    </label>


                                    <div class="checkout-field__input-wrapper">

                                        <i class="bi bi-envelope checkout-field__icon"></i>

                                        <input
                                            type="email"
                                            id="customer_email"
                                            name="customer_email"
                                            class="checkout-field__input @error('customer_email') is-invalid @enderror"
                                            value="{{ old('customer_email', $user->email) }}"
                                            placeholder="ivan@example.com"
                                            autocomplete="email"
                                        >

                                    </div>


                                    @error('customer_email')

                                        <div class="checkout-field__error">
                                            {{ $message }}
                                        </div>

                                    @enderror

                                </div>


                                {{-- =========================================
                                     Способ доставки
                                ========================================== --}}
                                <div class="checkout-section">

                                    <h3 class="checkout-section__title">
                                        <i class="bi bi-truck"></i>
                                        Способ доставки
                                        <span class="checkout-required">*</span>
                                    </h3>


                                    <div class="checkout-delivery__options">

                                        {{-- Курьер --}}
                                        <label class="checkout-option">

                                            <input
                                                type="radio"
                                                name="delivery_method"
                                                value="courier"
                                                {{ old('delivery_method', 'courier') === 'courier' ? 'checked' : '' }}
                                            >

                                            <span class="checkout-option__icon">
                                                <i class="bi bi-truck"></i>
                                            </span>

                                            <span class="checkout-delivery__content">

                                                <strong>
                                                    Курьерская доставка
                                                </strong>

                                                <small>
                                                    Доставка по указанному адресу
                                                </small>

                                            </span>

                                        </label>


                                        {{-- Самовывоз --}}
                                        <label class="checkout-option">

                                            <input
                                                type="radio"
                                                name="delivery_method"
                                                value="pickup"
                                                {{ old('delivery_method') === 'pickup' ? 'checked' : '' }}
                                            >

                                            <span class="checkout-option__icon">
                                                <i class="bi bi-shop"></i>
                                            </span>

                                            <span class="checkout-delivery__content">

                                                <strong>
                                                    Самовывоз
                                                </strong>

                                                <small>
                                                    Забрать заказ самостоятельно
                                                </small>

                                            </span>

                                        </label>

                                    </div>


                                    @error('delivery_method')

                                        <div class="checkout-field__error">
                                            {{ $message }}
                                        </div>

                                    @enderror

                                </div>


                                {{-- Адрес доставки --}}
                                <div
                                    class="checkout-field"
                                    id="delivery-address-field"
                                >

                                    <label
                                        for="delivery_address"
                                        class="checkout-field__label"
                                    >
                                        Адрес доставки
                                        <span class="checkout-required">*</span>
                                    </label>


                                    <div class="checkout-field__input-wrapper checkout-field__input-wrapper--textarea">

                                        <i class="bi bi-geo-alt checkout-field__icon"></i>

                                        <textarea
                                            id="delivery_address"
                                            name="delivery_address"
                                            class="checkout-field__input checkout-field__textarea @error('delivery_address') is-invalid @enderror"
                                            placeholder="Введите адрес доставки"
                                        >{{ old('delivery_address') }}</textarea>

                                    </div>


                                    @error('delivery_address')

                                        <div class="checkout-field__error">
                                            {{ $message }}
                                        </div>

                                    @enderror

                                </div>


                                {{-- =========================================
                                     Способ оплаты
                                ========================================== --}}
                                <div class="checkout-section">

                                    <h3 class="checkout-section__title">
                                        <i class="bi bi-credit-card"></i>
                                        Способ оплаты
                                        <span class="checkout-required">*</span>
                                    </h3>


                                    <div class="checkout-payment__options">

                                        {{-- Наличными --}}
                                        <label class="checkout-option checkout-payment__option">

                                            <input
                                                type="radio"
                                                name="payment_method"
                                                value="cash"
                                                {{ old('payment_method', 'cash') === 'cash' ? 'checked' : '' }}
                                            >

                                            <span class="checkout-option__icon">
                                                <i class="bi bi-cash-stack"></i>
                                            </span>

                                            <span>
                                                Наличными
                                            </span>

                                        </label>


                                        {{-- Онлайн --}}
                                        <label class="checkout-option checkout-payment__option">

                                            <input
                                                type="radio"
                                                name="payment_method"
                                                value="online"
                                                {{ old('payment_method') === 'online' ? 'checked' : '' }}
                                            >

                                            <span class="checkout-option__icon">
                                                <i class="bi bi-credit-card"></i>
                                            </span>

                                            <span>
                                                Онлайн
                                            </span>

                                        </label>


                                        {{-- QR --}}
                                        <label class="checkout-option checkout-payment__option">

                                            <input
                                                type="radio"
                                                name="payment_method"
                                                value="qr"
                                                {{ old('payment_method') === 'qr' ? 'checked' : '' }}
                                            >

                                            <span class="checkout-option__icon">
                                                <i class="bi bi-qr-code"></i>
                                            </span>

                                            <span>
                                                QR-код
                                            </span>

                                        </label>

                                    </div>


                                    @error('payment_method')

                                        <div class="checkout-field__error">
                                            {{ $message }}
                                        </div>

                                    @enderror

                                </div>


                                {{-- Комментарий --}}
                                <div class="checkout-field">

                                    <label
                                        for="comment"
                                        class="checkout-field__label"
                                    >
                                        Комментарий
                                        <span>
                                            (необязательно)
                                        </span>
                                    </label>


                                    <div class="checkout-field__input-wrapper checkout-field__input-wrapper--textarea">

                                        <i class="bi bi-chat-dots checkout-field__icon"></i>

                                        <textarea
                                            id="comment"
                                            name="comment"
                                            class="checkout-field__input checkout-field__textarea @error('comment') is-invalid @enderror"
                                            placeholder="Комментарий к заказу"
                                        >{{ old('comment') }}</textarea>

                                    </div>


                                    @error('comment')
                                        <div class="checkout-field__error">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                {{-- Кнопка --}}
                                <button type="submit" class="checkout-submit">
                                    <span>
                                        Оформить заказ
                                    </span>
                                    <i class="bi bi-arrow-right"></i>
                                </button>

                                <div class="checkout-form__security mt-3">
                                    <i class="bi bi-lock"></i>
                                    <span>
                                        Ваши данные защищены и не передаются третьим лицам
                                    </span>
                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- =========================================
                         Состав заказа
                    ========================================== --}}
                    <aside class="checkout-sidebar">

                        <div class="checkout-summary">

                            <div class="checkout-summary__body">

                                <h2 class="checkout-summary__title">
                                    Ваш заказ
                                </h2>


                                @foreach ($cart->items as $item)

                                    <div class="checkout-product">

                                        <a
                                            href="{{ $item->productUrl }}"
                                            class="checkout-product__image"
                                        >

                                            @if ($item->imageUrl)

                                                <img
                                                    src="{{ $item->imageUrl }}"
                                                    alt="{{ $item->productName }}"
                                                >

                                            @else

                                                <div class="checkout-product__placeholder">

                                                    <i class="bi bi-image"></i>

                                                </div>

                                            @endif

                                        </a>


                                        <div class="checkout-product__info">

                                            <a
                                                href="{{ $item->productUrl }}"
                                                class="checkout-product__name"
                                            >
                                                {{ $item->productName }}
                                            </a>


                                            @if ($item->colorName)

                                                <span class="checkout-product__attribute">
                                                    Цвет: {{ $item->colorName }}
                                                </span>

                                            @endif


                                            @if ($item->sizeName)

                                                <span class="checkout-product__attribute">
                                                    Размер: {{ $item->sizeName }}
                                                </span>

                                            @endif


                                            <div class="checkout-product__bottom">

                                                <span>
                                                    {{ $item->quantity }} шт.
                                                </span>

                                                <strong>
                                                    {{ $item->itemTotalFormatted }}
                                                </strong>

                                            </div>

                                        </div>

                                    </div>

                                @endforeach


                                <div class="checkout-summary__divider"></div>


                                <div class="checkout-summary__row">

                                    <span>
                                        Количество
                                    </span>

                                    <strong>
                                        {{ $cart->quantity }}
                                        {{ $cart->quantityLabel }}
                                    </strong>

                                </div>


                                <div class="checkout-summary__row">

                                    <span>
                                        Доставка
                                    </span>

                                    <strong>
                                        Бесплатно
                                    </strong>

                                </div>


                                <div class="checkout-summary__divider"></div>


                                <div class="checkout-summary__total">

                                    <span>
                                        Итого
                                    </span>

                                    <strong>
                                        {{ $cart->totalFormatted }}
                                    </strong>

                                </div>

                            </div>


                            <div class="checkout-summary__security">

                                <i class="bi bi-shield-check"></i>

                                <div>

                                    <strong>
                                        Безопасное оформление
                                    </strong>

                                    <span>
                                        Ваши данные защищены
                                    </span>

                                </div>

                            </div>

                        </div>

                    </aside>

                </form>


                {{-- =========================================
                     Преимущества
                ========================================== --}}
                <div class="checkout-benefits">

                    <div class="checkout-benefit">

                        <i class="bi bi-truck"></i>

                        <div>

                            <strong>
                                Быстрая доставка
                            </strong>

                            <span>
                                По Ташкенту
                            </span>

                        </div>

                    </div>


                    <div class="checkout-benefit">

                        <i class="bi bi-shield-check"></i>

                        <div>

                            <strong>
                                Безопасная покупка
                            </strong>

                            <span>
                                Защита данных
                            </span>

                        </div>

                    </div>


                    <div class="checkout-benefit">

                        <i class="bi bi-arrow-repeat"></i>

                        <div>

                            <strong>
                                Удобный возврат
                            </strong>

                            <span>
                                Если что-то не подошло
                            </span>

                        </div>

                    </div>


                    <div class="checkout-benefit">

                        <i class="bi bi-headset"></i>

                        <div>

                            <strong>
                                Поддержка
                            </strong>

                            <span>
                                Всегда на связи
                            </span>

                        </div>

                    </div>


                    <div class="checkout-benefit">

                        <i class="bi bi-water"></i>

                        <div>

                            <strong>
                                Aquashoes
                            </strong>

                            <span>
                                Для активной жизни
                            </span>

                        </div>

                    </div>

                </div>

            @endif

        </div>

    </section>

@endsection