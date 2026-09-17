@extends('layouts.app')

@section('title', 'Заказ ' . $data->order->order_number . ' — Aquashoes.uz')

@section('description', 'Информация о заказе ' . $data->order->order_number)

@section('content')

    @php
        $order = $data->order;

        $statusLabels = [
            'pending' => 'Ожидает подтверждения',
            'confirmed' => 'Подтверждён',
            'processing' => 'В обработке',
            'shipped' => 'Передан в доставку',
            'delivered' => 'Доставлен',
            'cancelled' => 'Отменён',
        ];

        $deliveryLabels = [
            'courier' => 'Курьерская доставка',
            'pickup' => 'Самовывоз',
        ];

        $paymentLabels = [
            'cash' => 'Наличными',
            'online' => 'Онлайн',
            'qr' => 'QR-код',
        ];
    @endphp

    <main class="order-show-page">

        <div class="container">

            {{-- Breadcrumbs --}}
            <nav class="breadcrumbs order-show-page__breadcrumbs" aria-label="Хлебные крошки">
                <a href="{{ url('/') }}">
                    Главная
                </a>

                <span class="breadcrumbs__separator">
                    /
                </span>

                <a href="{{ route('orders.index') }}">
                    Мои заказы
                </a>

                <span class="breadcrumbs__separator">
                    /
                </span>

                <span>
                    {{ $order->order_number }}
                </span>
            </nav>

            {{-- Header --}}
            <header class="order-show-page__header">

                <div class="order-show-page__header-content">

                    <span class="order-show-page__eyebrow">
                        Детали заказа
                    </span>

                    <h1 class="order-show-page__title">
                        Заказ {{ $order->order_number }}
                    </h1>

                    <p class="order-show-page__date">
                        <i class="bi bi-calendar3"></i>

                        {{ $order->created_at->format('d.m.Y в H:i') }}
                    </p>

                </div>

                <div class="order-show-page__status
                    order-show-page__status--{{ $order->status }}">

                    <span class="order-show-page__status-dot"></span>

                    {{ $statusLabels[$order->status] ?? $order->status }}

                </div>

            </header>

            <div class="order-show-page__layout">

                {{-- Main column --}}
                <div class="order-show-page__main">

                    {{-- Products --}}
                    <section class="order-show-card">

                        <div class="order-show-card__header">

                            <div class="order-show-card__title-wrapper">

                                <span class="order-show-card__icon">
                                    <i class="bi bi-bag"></i>
                                </span>

                                <div>
                                    <h2 class="order-show-card__title">
                                        Товары
                                    </h2>

                                    <p class="order-show-card__subtitle">
                                        {{ trans_choice(
                                            'товар|товара|товаров',
                                            $data->items->count()
                                        ) }}
                                    </p>
                                </div>

                            </div>

                        </div>

                        <div class="order-items">

                            @foreach ($data->items as $item)

                                <article class="order-item">

                                    <div class="order-item__image">

                                        @if ($item->image)

                                            <img
                                                src="{{ asset('storage/' . $item->image) }}"
                                                alt="{{ $item->productName }}"
                                            >

                                        @else

                                            <div class="order-item__image-placeholder">
                                                <i class="bi bi-image"></i>
                                            </div>

                                        @endif

                                    </div>

                                    <div class="order-item__content">

                                        <h3 class="order-item__name">
                                            {{ $item->productName }}
                                        </h3>

                                        @if ($item->sku)

                                            <div class="order-item__sku">
                                                Артикул: {{ $item->sku }}
                                            </div>

                                        @endif

                                        <div class="order-item__properties">

                                            @if ($item->colorName)

                                                <span>
                                                    <strong>Цвет:</strong>
                                                    {{ $item->colorName }}
                                                </span>

                                            @endif

                                            @if ($item->sizeName)

                                                <span>
                                                    <strong>Размер:</strong>
                                                    {{ $item->sizeName }}
                                                </span>

                                            @endif

                                            <span>
                                                <strong>Количество:</strong>
                                                {{ $item->quantity }}
                                            </span>

                                        </div>

                                    </div>

                                    <div class="order-item__price">

                                        <span class="order-item__unit-price">
                                            {{ number_format($item->price, 0, ',', ' ') }}
                                            сум × {{ $item->quantity }}
                                        </span>

                                        <strong class="order-item__total">
                                            {{ number_format($item->total, 0, ',', ' ') }}
                                            сум
                                        </strong>

                                    </div>

                                </article>

                            @endforeach

                        </div>

                    </section>

                    {{-- Delivery --}}
                    <section class="order-show-card">

                        <div class="order-show-card__header">

                            <div class="order-show-card__title-wrapper">

                                <span class="order-show-card__icon">
                                    <i class="bi bi-truck"></i>
                                </span>

                                <div>
                                    <h2 class="order-show-card__title">
                                        Доставка
                                    </h2>

                                    <p class="order-show-card__subtitle">
                                        Способ получения заказа
                                    </p>
                                </div>

                            </div>

                        </div>

                        <div class="order-info">

                            <div class="order-info__row">

                                <span class="order-info__label">
                                    Способ доставки
                                </span>

                                <span class="order-info__value">
                                    {{ $deliveryLabels[$order->delivery_method] ?? $order->delivery_method }}
                                </span>

                            </div>

                            @if ($order->delivery_method === 'courier' && $order->delivery_address)

                                <div class="order-info__row">

                                    <span class="order-info__label">
                                        Адрес доставки
                                    </span>

                                    <span class="order-info__value">
                                        {{ $order->delivery_address }}
                                    </span>

                                </div>

                            @endif

                        </div>

                    </section>

                    {{-- Payment --}}
                    <section class="order-show-card">

                        <div class="order-show-card__header">

                            <div class="order-show-card__title-wrapper">

                                <span class="order-show-card__icon">
                                    <i class="bi bi-credit-card"></i>
                                </span>

                                <div>
                                    <h2 class="order-show-card__title">
                                        Оплата
                                    </h2>

                                    <p class="order-show-card__subtitle">
                                        Информация об оплате
                                    </p>
                                </div>

                            </div>

                        </div>

                        <div class="order-info">

                            <div class="order-info__row">

                                <span class="order-info__label">
                                    Способ оплаты
                                </span>

                                <span class="order-info__value">
                                    {{ $paymentLabels[$order->payment_method] ?? $order->payment_method }}
                                </span>

                            </div>

                            <div class="order-info__row">

                                <span class="order-info__label">
                                    Статус оплаты
                                </span>

                                <span class="order-info__value
                                    order-info__value--payment">

                                    @if ($order->payment_status === 'paid')

                                        <i class="bi bi-check-circle"></i>
                                        Оплата получена

                                    @else

                                        <i class="bi bi-clock"></i>
                                        Ожидает оплаты

                                    @endif

                                </span>

                            </div>

                        </div>

                    </section>

                    {{-- Recipient --}}
                    <section class="order-show-card">

                        <div class="order-show-card__header">

                            <div class="order-show-card__title-wrapper">

                                <span class="order-show-card__icon">
                                    <i class="bi bi-person"></i>
                                </span>

                                <div>
                                    <h2 class="order-show-card__title">
                                        Получатель
                                    </h2>

                                    <p class="order-show-card__subtitle">
                                        Контактные данные
                                    </p>
                                </div>

                            </div>

                        </div>

                        <div class="order-info">

                            <div class="order-info__row">

                                <span class="order-info__label">
                                    Имя
                                </span>

                                <span class="order-info__value">
                                    {{ $order->customer_name }}
                                </span>

                            </div>

                            <div class="order-info__row">

                                <span class="order-info__label">
                                    Телефон
                                </span>

                                <a
                                    href="tel:{{ $order->customer_phone }}"
                                    class="order-info__value order-info__value--link"
                                >
                                    {{ $order->customer_phone }}
                                </a>

                            </div>

                            @if ($order->customer_email)

                                <div class="order-info__row">

                                    <span class="order-info__label">
                                        Email
                                    </span>

                                    <a
                                        href="mailto:{{ $order->customer_email }}"
                                        class="order-info__value order-info__value--link"
                                    >
                                        {{ $order->customer_email }}
                                    </a>

                                </div>

                            @endif

                        </div>

                    </section>

                    {{-- Comment --}}
                    @if ($order->comment)

                        <section class="order-show-card order-show-card--comment">

                            <div class="order-show-card__header">

                                <div class="order-show-card__title-wrapper">

                                    <span class="order-show-card__icon">
                                        <i class="bi bi-chat-left-text"></i>
                                    </span>

                                    <div>
                                        <h2 class="order-show-card__title">
                                            Комментарий
                                        </h2>
                                    </div>

                                </div>

                            </div>

                            <p class="order-show-card__comment">
                                {{ $order->comment }}
                            </p>

                        </section>

                    @endif

                </div>

                {{-- Sidebar --}}
                <aside class="order-show-page__sidebar">

                    <section class="order-summary">

                        <div class="order-summary__header">

                            <h2 class="order-summary__title">
                                Стоимость заказа
                            </h2>

                        </div>

                        <div class="order-summary__rows">

                            <div class="order-summary__row">

                                <span>
                                    Товары
                                </span>

                                <span>
                                    {{ number_format($order->subtotal, 0, ',', ' ') }}
                                    сум
                                </span>

                            </div>

                            <div class="order-summary__row">

                                <span>
                                    Доставка
                                </span>

                                <span>

                                    @if ((float) $order->delivery_price > 0)

                                        {{ number_format($order->delivery_price, 0, ',', ' ') }}
                                        сум

                                    @else

                                        Бесплатно

                                    @endif

                                </span>

                            </div>

                        </div>

                        <div class="order-summary__total">

                            <span>
                                Итого
                            </span>

                            <strong>
                                {{ number_format($order->total, 0, ',', ' ') }}
                                сум
                            </strong>

                        </div>

                    </section>

                    <div class="order-show-page__actions">

                        <a
                            href="{{ route('orders.index') }}"
                            class="order-show-page__button order-show-page__button--secondary"
                        >
                            <i class="bi bi-arrow-left"></i>
                            Все заказы
                        </a>

                        <a
                            href="{{ route('products.index') }}"
                            class="order-show-page__button order-show-page__button--primary"
                        >
                            Продолжить покупки
                            <i class="bi bi-arrow-right"></i>
                        </a>

                    </div>

                    <div class="order-show-page__note">

                        <i class="bi bi-info-circle"></i>

                        <p>
                            Сохраните номер заказа
                            <strong>{{ $order->order_number }}</strong>,
                            чтобы быстро найти информацию о покупке.
                        </p>

                    </div>

                </aside>

            </div>

        </div>

        {{-- Decorative waves --}}
        <div class="order-show-page__waves" aria-hidden="true">
            <span></span>
            <span></span>
            <span></span>
        </div>

    </main>

@endsection