@extends('layouts.app')

@section('title', 'Мои заказы — Aquashoes.uz')

@section('description', 'История ваших заказов в интернет-магазине Aquashoes.uz.')

@section('content')

    <main class="orders-page">

        <div class="container">

            {{-- Хлебные крошки --}}
            <nav
                class="orders-page__breadcrumbs"
                aria-label="Хлебные крошки"
            >
                <a href="{{ route('products.index') }}">
                    Каталог
                </a>

                <i class="bi bi-chevron-right"></i>

                <span>
                    Мои заказы
                </span>
            </nav>

            {{-- Заголовок --}}
            <div class="orders-page__header">

                <div>
                    <span class="orders-page__eyebrow">
                        Личный кабинет
                    </span>

                    <h1 class="orders-page__title">
                        Мои заказы
                    </h1>

                    <p class="orders-page__subtitle">
                        Здесь вы можете посмотреть историю своих заказов.
                    </p>
                </div>

                <div class="orders-page__header-icon">
                    <i class="bi bi-bag-check"></i>
                </div>

            </div>

            @if ($orders->isEmpty())

                {{-- Пустое состояние --}}
                <section class="orders-empty">

                    <div class="orders-empty__icon">
                        <i class="bi bi-bag"></i>
                    </div>

                    <h2 class="orders-empty__title">
                        У вас пока нет заказов
                    </h2>

                    <p class="orders-empty__text">
                        Выберите понравившиеся аквашузы
                        и оформите свой первый заказ.
                    </p>

                    <a
                        href="{{ route('products.index') }}"
                        class="orders-empty__button"
                    >
                        <span>
                            Перейти в каталог
                        </span>

                        <i class="bi bi-arrow-right"></i>
                    </a>

                </section>

            @else

                {{-- Список заказов --}}
                <section class="orders-list">

                    @foreach ($orders as $order)

                        <article class="order-card">

                            {{-- Верхняя часть --}}
                            <div class="order-card__header">

                                <div class="order-card__number">

                                    <span class="order-card__label">
                                        Заказ
                                    </span>

                                    <strong class="order-card__number-value">
                                        {{ $order->order_number }}
                                    </strong>

                                </div>

                                <div class="order-card__date">
                                    <i class="bi bi-calendar3"></i>

                                    <span>
                                        {{ $order->created_at->format('d.m.Y') }}
                                    </span>
                                </div>

                            </div>

                            {{-- Основная информация --}}
                            <div class="order-card__body">

                                <div class="order-card__info">

                                    <div class="order-card__info-item">

                                        <span class="order-card__info-icon">
                                            <i class="bi bi-box-seam"></i>
                                        </span>

                                        <div>
                                            <span class="order-card__info-label">
                                                Статус заказа
                                            </span>

                                            <strong class="order-card__status order-card__status--{{ $order->status }}">
                                                @switch($order->status)

                                                    @case('pending')
                                                        Ожидает подтверждения
                                                        @break

                                                    @case('confirmed')
                                                        Подтверждён
                                                        @break

                                                    @case('processing')
                                                        В обработке
                                                        @break

                                                    @case('shipped')
                                                        Передан в доставку
                                                        @break

                                                    @case('delivered')
                                                        Доставлен
                                                        @break

                                                    @case('cancelled')
                                                        Отменён
                                                        @break

                                                    @default
                                                        {{ $order->status }}

                                                @endswitch
                                            </strong>
                                        </div>

                                    </div>

                                    <div class="order-card__info-item">

                                        <span class="order-card__info-icon">
                                            <i class="bi bi-truck"></i>
                                        </span>

                                        <div>
                                            <span class="order-card__info-label">
                                                Доставка
                                            </span>

                                            <strong class="order-card__info-value">

                                                @if ($order->delivery_method === 'courier')
                                                    Курьерская доставка
                                                @elseif ($order->delivery_method === 'pickup')
                                                    Самовывоз
                                                @else
                                                    —
                                                @endif

                                            </strong>
                                        </div>

                                    </div>

                                    <div class="order-card__info-item">

                                        <span class="order-card__info-icon">
                                            <i class="bi bi-credit-card"></i>
                                        </span>

                                        <div>
                                            <span class="order-card__info-label">
                                                Оплата
                                            </span>

                                            <strong class="order-card__info-value">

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

                                </div>

                                {{-- Сумма --}}
                                <div class="order-card__total">

                                    <span class="order-card__total-label">
                                        Сумма заказа
                                    </span>

                                    <strong class="order-card__total-value">
                                        {{ number_format($order->total, 0, '.', ' ') }}
                                        <span>сум</span>
                                    </strong>

                                </div>

                            </div>

                            {{-- Нижняя часть --}}
                            <div class="order-card__footer">

                                <span class="order-card__payment-status">

                                    <i
                                        class="bi
                                            @if ($order->payment_status === 'paid')
                                                bi-check-circle
                                            @else
                                                bi-clock
                                            @endif
                                    "></i>

                                    @if ($order->payment_status === 'paid')
                                        Оплата получена
                                    @else
                                        Ожидает оплаты
                                    @endif

                                </span>

                                <div class="order-card__footer-actions">

                                    <span class="order-card__footer-number">
                                        {{ $order->order_number }}
                                    </span>

                                    <a
                                        href="{{ route('orders.show', $order->order_number) }}"
                                        class="order-card__details"
                                    >
                                        Подробнее
                                        <i class="bi bi-arrow-right"></i>
                                    </a>

                                </div>

                            </div>

                        </article>

                    @endforeach

                </section>

                {{-- Пагинация --}}
                @if ($orders->hasPages())

                    <div class="orders-page__pagination">
                        {{ $orders->links() }}
                    </div>

                @endif

            @endif

        </div>

        {{-- Декоративная волна --}}
        <div
            class="orders-page__waves"
            aria-hidden="true"
        ></div>

    </main>

@endsection