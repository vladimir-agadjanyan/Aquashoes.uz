@extends('layouts.app')

@section('content')

    <main class="account-page">

        <div class="container">

            {{-- Breadcrumbs --}}
            <nav class="account-page__breadcrumbs" aria-label="Хлебные крошки">
                <a href="{{ url('/') }}">
                    Главная
                </a>

                <i class="bi bi-chevron-right"></i>

                <span>
                    Личный кабинет
                </span>
            </nav>

            {{-- Page header --}}
            <div class="account-page__header">

                <div>
                    <span class="account-page__eyebrow">
                        Личный кабинет
                    </span>

                    <h1 class="account-page__title">
                        Добро пожаловать, {{ $user->name }}!
                    </h1>

                    <p class="account-page__subtitle">
                        Управляйте своими данными и заказами
                    </p>
                </div>

                <div class="account-page__header-icon">
                    <i class="bi bi-person"></i>
                </div>

            </div>

            {{-- Dashboard --}}
            <div class="account-page__dashboard">

                {{-- Sidebar --}}
                <aside class="account-page__sidebar">

                    <div class="account-page__sidebar-title">
                        Личный кабинет
                    </div>

                    <nav class="account-page__nav">

                        <a
                            href="{{ route('account.index') }}"
                            class="account-page__nav-link is-active"
                        >
                            <i class="bi bi-grid"></i>
                            <span>Главная</span>
                        </a>

                        <a href="{{ route('account.profile') }}" class="account-page__nav-link">
                            <i class="bi bi-person"></i>
                            <span>Профиль</span>
                        </a>

                        <a
                            href="{{ route('orders.index') }}"
                            class="account-page__nav-link"
                        >
                            <i class="bi bi-box-seam"></i>
                            <span>Мои заказы</span>

                            @if ($ordersCount > 0)
                                <span class="account-page__nav-count">
                                    {{ $ordersCount }}
                                </span>
                            @endif
                        </a>

                    </nav>

                    <div class="account-page__sidebar-divider"></div>

                    <form
                        action="{{ route('logout') }}"
                        method="POST"
                    >
                        @csrf

                        <button
                            type="submit"
                            class="account-page__logout"
                        >
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Выйти</span>
                        </button>
                    </form>

                </aside>

                {{-- Main content --}}
                <div class="account-page__content">

                    {{-- Profile card --}}
                    <section
                        class="account-page__profile-card"
                        id="profile"
                    >

                        <div class="account-page__profile-top">

                            <div class="account-page__profile-avatar">
                                <i class="bi bi-person"></i>
                            </div>

                            <div class="account-page__profile-info">

                                <span class="account-page__card-eyebrow">
                                    Ваш профиль
                                </span>

                                <h2 class="account-page__profile-name">
                                    {{ $user->name }}
                                </h2>

                            </div>

                        </div>

                        <div class="account-page__profile-details">

                            <div class="account-page__profile-detail">

                                <div class="account-page__detail-icon">
                                    <i class="bi bi-telephone"></i>
                                </div>

                                <div>
                                    <span>
                                        Телефон
                                    </span>

                                    <strong>
                                        {{ $user->phone ?: 'Не указан' }}
                                    </strong>
                                </div>

                            </div>

                            <div class="account-page__profile-detail">

                                <div class="account-page__detail-icon">
                                    <i class="bi bi-envelope"></i>
                                </div>

                                <div>
                                    <span>
                                        Email
                                    </span>

                                    <strong>
                                        {{ $user->email }}
                                    </strong>
                                </div>

                            </div>

                        </div>

                    </section>

                    {{-- Orders summary --}}
                    <section class="account-page__summary-grid">

                        <div class="account-page__summary-card">

                            <div class="account-page__summary-icon">
                                <i class="bi bi-box-seam"></i>
                            </div>

                            <div>
                                <span>
                                    Всего заказов
                                </span>

                                <strong>
                                    {{ $ordersCount }}
                                </strong>
                            </div>

                        </div>

                        <a
                            href="{{ route('orders.index') }}"
                            class="account-page__summary-card account-page__summary-card--link"
                        >

                            <div class="account-page__summary-icon">
                                <i class="bi bi-arrow-right"></i>
                            </div>

                            <div>
                                <span>
                                    Мои заказы
                                </span>

                                <strong>
                                    Перейти
                                </strong>
                            </div>

                        </a>

                    </section>

                    {{-- Recent orders --}}
                    <section class="account-page__orders">

                        <div class="account-page__section-header">

                            <div>
                                <span class="account-page__card-eyebrow">
                                    История покупок
                                </span>

                                <h2 class="account-page__section-title">
                                    Последние заказы
                                </h2>
                            </div>

                            @if ($ordersCount > 0)
                                <a
                                    href="{{ route('orders.index') }}"
                                    class="account-page__all-link"
                                >
                                    Все заказы
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            @endif

                        </div>

                        @if ($orders->isNotEmpty())

                            <div class="account-page__orders-list">

                                @foreach ($orders as $order)

                                    <article class="account-page__order-card">

                                        <div class="account-page__order-main">

                                            <div class="account-page__order-icon">
                                                <i class="bi bi-bag"></i>
                                            </div>

                                            <div class="account-page__order-info">

                                                <a
                                                    href="{{ route('orders.show', $order->order_number) }}"
                                                    class="account-page__order-number"
                                                >
                                                    {{ $order->order_number }}
                                                </a>

                                                <span class="account-page__order-date">
                                                    {{ $order->created_at->format('d.m.Y') }}
                                                </span>

                                            </div>

                                        </div>

                                        <div class="account-page__order-status">

                                            @switch($order->status)

                                                @case('pending')
                                                    <span class="account-page__status account-page__status--pending">
                                                        Ожидает подтверждения
                                                    </span>
                                                    @break

                                                @case('confirmed')
                                                    <span class="account-page__status account-page__status--confirmed">
                                                        Подтверждён
                                                    </span>
                                                    @break

                                                @case('processing')
                                                    <span class="account-page__status account-page__status--processing">
                                                        В обработке
                                                    </span>
                                                    @break

                                                @case('shipped')
                                                    <span class="account-page__status account-page__status--shipped">
                                                        Передан в доставку
                                                    </span>
                                                    @break

                                                @case('delivered')
                                                    <span class="account-page__status account-page__status--delivered">
                                                        Доставлен
                                                    </span>
                                                    @break

                                                @case('cancelled')
                                                    <span class="account-page__status account-page__status--cancelled">
                                                        Отменён
                                                    </span>
                                                    @break

                                                @default
                                                    <span class="account-page__status">
                                                        {{ $order->status }}
                                                    </span>

                                            @endswitch

                                        </div>

                                        <div class="account-page__order-total">

                                            <span>
                                                Сумма
                                            </span>

                                            <strong>
                                                {{ number_format($order->total, 0, '.', ' ') }}
                                                сум
                                            </strong>

                                        </div>

                                        <a
                                            href="{{ route('orders.show', $order->order_number) }}"
                                            class="account-page__order-link"
                                            aria-label="Подробнее о заказе {{ $order->order_number }}"
                                        >
                                            <i class="bi bi-arrow-up-right"></i>
                                        </a>

                                    </article>

                                @endforeach

                            </div>

                        @else

                            <div class="account-page__empty">

                                <div class="account-page__empty-icon">
                                    <i class="bi bi-bag"></i>
                                </div>

                                <h3>
                                    У вас пока нет заказов
                                </h3>

                                <p>
                                    Найдите подходящие аквашузы в каталоге и оформите свой первый заказ.
                                </p>

                                <a
                                    href="{{ route('products.index') }}"
                                    class="account-page__empty-button"
                                >
                                    Перейти в каталог
                                    <i class="bi bi-arrow-right"></i>
                                </a>

                            </div>

                        @endif

                    </section>

                </div>

            </div>

            {{-- Benefits --}}
            <section class="account-page__benefits">

                <div class="account-page__benefit">

                    <div class="account-page__benefit-icon">
                        <i class="bi bi-truck"></i>
                    </div>

                    <div>
                        <strong>
                            Удобная доставка
                        </strong>

                        <span>
                            Доставим заказ прямо к вам
                        </span>
                    </div>

                </div>

                <div class="account-page__benefit">

                    <div class="account-page__benefit-icon">
                        <i class="bi bi-credit-card"></i>
                    </div>

                    <div>
                        <strong>
                            Удобная оплата
                        </strong>

                        <span>
                            Несколько способов оплаты
                        </span>
                    </div>

                </div>

                <div class="account-page__benefit">

                    <div class="account-page__benefit-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>

                    <div>
                        <strong>
                            Безопасная покупка
                        </strong>

                        <span>
                            Ваши данные под защитой
                        </span>
                    </div>

                </div>

            </section>

        </div>

    </main>

@endsection