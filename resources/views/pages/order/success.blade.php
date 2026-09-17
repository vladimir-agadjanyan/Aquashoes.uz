@extends('layouts.app')

@section('title', 'Заказ оформлен — Aquashoes.uz')

@section('description', 'Ваш заказ успешно оформлен в интернет-магазине Aquashoes.uz.')

@section('content')

    <main class="order-success-page">

        <div class="container">

            {{-- Breadcrumbs --}}
            <nav
                class="order-success-page__breadcrumbs"
                aria-label="Хлебные крошки"
            >
                <a href="{{ route('products.index') }}">
                    Каталог
                </a>

                <i class="bi bi-chevron-right"></i>

                <span>
                    Заказ оформлен
                </span>
            </nav>


            {{-- Decorative header --}}
            <div
                class="order-success-page__decoration"
                aria-hidden="true"
            >

                <img
                    src="{{ Vite::asset('resources/images/decor/shell_web.png') }}"
                    alt=""
                    class="order-success-page__shell"
                >

                <img
                    src="{{ Vite::asset('resources/images/decor/star.png') }}"
                    alt=""
                    class="order-success-page__starfish"
                >

            </div>


            {{-- Success card --}}
            <section class="order-success">

                {{-- Success icon --}}
                <div class="order-success__icon">
                    <i class="bi bi-check-lg"></i>
                </div>


                {{-- Title --}}
                <h1 class="order-success__title">
                    Заказ успешно оформлен!
                </h1>


                {{-- Description --}}
                <p class="order-success__text">
                    Спасибо за ваш заказ. Мы свяжемся с вами
                    для подтверждения заказа.
                </p>


                {{-- Order number --}}
                <div class="order-success__number">

                    <div class="order-success__number-content">

                        <span class="order-success__number-label">
                            Номер заказа
                        </span>

                        <strong class="order-success__number-value">
                            {{ $order->order_number }}
                        </strong>

                    </div>

                    <button
                        type="button"
                        class="order-success__copy"
                        data-order-number="{{ $order->order_number }}"
                        aria-label="Скопировать номер заказа"
                    >
                        <i class="bi bi-copy"></i>
                    </button>

                </div>


                {{-- Order details --}}
                <div class="order-success__details">

                    {{-- Total --}}
                    <div class="order-success__row">

                        <div class="order-success__row-left">

                            <span class="order-success__row-icon">
                                <i class="bi bi-stack"></i>
                            </span>

                            <span class="order-success__row-label">
                                Сумма заказа
                            </span>

                        </div>

                        <strong class="order-success__row-value">
                            {{ number_format($order->total, 0, '.', ' ') }} сум
                        </strong>

                    </div>


                    {{-- Phone --}}
                    <div class="order-success__row">

                        <div class="order-success__row-left">

                            <span class="order-success__row-icon">
                                <i class="bi bi-telephone"></i>
                            </span>

                            <span class="order-success__row-label">
                                Телефон
                            </span>

                        </div>

                        <strong class="order-success__row-value">
                            {{ $order->customer_phone }}
                        </strong>

                    </div>


                    {{-- Delivery --}}
                    <div class="order-success__row">

                        <div class="order-success__row-left">

                            <span class="order-success__row-icon">
                                <i class="bi bi-truck"></i>
                            </span>

                            <span class="order-success__row-label">
                                Способ доставки
                            </span>

                        </div>

                        <strong class="order-success__row-value">

                            @if ($order->delivery_method === 'courier')
                                Курьерская доставка
                            @else
                                Самовывоз
                            @endif

                        </strong>

                    </div>


                    {{-- Payment --}}
                    <div class="order-success__row">

                        <div class="order-success__row-left">

                            <span class="order-success__row-icon">
                                <i class="bi bi-credit-card"></i>
                            </span>

                            <span class="order-success__row-label">
                                Способ оплаты
                            </span>

                        </div>

                        <strong class="order-success__row-value">

                            @switch($order->payment_method)

                                @case('cash')
                                    Наличными
                                    @break

                                @case('online')
                                    Онлайн
                                    @break

                                @case('qr')
                                    QR-код
                                    @break

                                @default
                                    —
                            @endswitch

                        </strong>

                    </div>

                </div>


                {{-- Action --}}
                <div class="order-success__actions">

                    <a
                        href="{{ route('products.index') }}"
                        class="order-success__button"
                    >
                        <span>
                            Вернуться в каталог
                        </span>

                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>


                {{-- Information --}}
                <div class="order-success__note">

                    <span class="order-success__note-icon">
                        <i class="bi bi-info-circle"></i>
                    </span>

                    <span class="order-success__note-text">
                        Сохраните номер заказа. Он понадобится,
                        если вы захотите уточнить информацию о заказе.
                    </span>

                </div>

            </section>

        </div>


        {{-- Decorative waves --}}
        <div
            class="order-success-page__waves"
            aria-hidden="true"
        ></div>


        {{-- Bottom benefits --}}
        <div class="order-success-benefits">

            <div class="container">

                <div class="order-success-benefits__grid">

                    <div class="order-success-benefit">

                        <div class="order-success-benefit__icon">
                            <i class="bi bi-truck"></i>
                        </div>

                        <div class="order-success-benefit__content">
                            <strong>
                                Быстрая доставка
                            </strong>

                            <span>
                                по Ташкенту
                            </span>
                        </div>

                    </div>


                    <div class="order-success-benefit">

                        <div class="order-success-benefit__icon">
                            <i class="bi bi-shield-check"></i>
                        </div>

                        <div class="order-success-benefit__content">
                            <strong>
                                Оригинальные
                            </strong>

                            <span>
                                товары
                            </span>
                        </div>

                    </div>


                    <div class="order-success-benefit">

                        <div class="order-success-benefit__icon">
                            <i class="bi bi-headset"></i>
                        </div>

                        <div class="order-success-benefit__content">
                            <strong>
                                Поддержка
                            </strong>

                            <span>
                                клиентов
                            </span>
                        </div>

                    </div>


                    <div class="order-success-benefit">

                        <div class="order-success-benefit__icon">
                            <i class="bi bi-heart"></i>
                        </div>

                        <div class="order-success-benefit__content">
                            <strong>
                                Покупают
                            </strong>

                            <span>
                                с удовольствием
                            </span>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </main>

@endsection