@extends('layouts.app')

@section('content')

<main class="account-page profile-page">

    <div class="container">

        {{-- Хлебные крошки --}}
        <nav class="account-page__breadcrumbs" aria-label="Хлебные крошки">
            <a href="{{ url('/') }}">
                Главная
            </a>

            <i class="bi bi-chevron-right"></i>

            <a href="{{ route('account.index') }}">
                Личный кабинет
            </a>

            <i class="bi bi-chevron-right"></i>

            <span>
                Профиль
            </span>
        </nav>


        {{-- Заголовок --}}
        <div class="account-page__header">

            <div>

                <span class="account-page__eyebrow">
                    Личный кабинет
                </span>

                <h1 class="account-page__title">
                    Профиль
                </h1>

                <p class="account-page__subtitle">
                    Управляйте своими персональными данными
                </p>

            </div>

            <div class="account-page__header-icon">
                <i class="bi bi-person"></i>
            </div>

        </div>


        {{-- Большой белый блок --}}
        <div class="account-page__dashboard">

            <div class="account-page__dashboard-inner">


                {{-- ======================================== --}}
                {{-- Sidebar --}}
                {{-- ======================================== --}}

                <aside class="account-page__sidebar">

                    <div class="account-page__sidebar-title">
                        Личный кабинет
                    </div>


                    <nav class="account-page__nav">

                        <a
                            href="{{ route('account.index') }}"
                            class="account-page__nav-link"
                        >
                            <i class="bi bi-grid"></i>

                            <span>
                                Главная
                            </span>
                        </a>


                        <a
                            href="{{ route('account.profile') }}"
                            class="account-page__nav-link is-active"
                        >
                            <i class="bi bi-person"></i>

                            <span>
                                Профиль
                            </span>
                        </a>


                        <a
                            href="{{ route('orders.index') }}"
                            class="account-page__nav-link"
                        >
                            <i class="bi bi-box-seam"></i>

                            <span>
                                Мои заказы
                            </span>

                            @if (($ordersCount ?? 0) > 0)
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

                            <span>
                                Выйти
                            </span>
                        </button>
                    </form>


                    {{-- Декоративный блок --}}
                    <div class="profile-page__sidebar-decoration">

                        {{-- <div class="profile-page__shell">

                            <img
                                src="{{ Vite::asset('resources/images/decor/shell_profile.png') }}"
                                alt=""
                            >

                        </div> --}}


                        <div class="profile-page__brand">

                            <strong>
                                AQUASHOES.UZ
                            </strong>

                            <span>
                                Больше, чем обувь
                            </span>

                            <span>
                                для воды
                            </span>

                        </div>

                    </div>

                </aside>


                {{-- ======================================== --}}
                {{-- Profile content --}}
                {{-- ======================================== --}}

                <div class="account-page__content">


                    {{-- Success --}}
                    @if (session('success'))

                        <div class="profile-page__alert profile-page__alert--success">

                            <i class="bi bi-check-circle"></i>

                            <div>

                                <strong>
                                    Профиль обновлён
                                </strong>

                                <span>
                                    {{ session('success') }}
                                </span>

                            </div>

                            <button
                                type="button"
                                class="profile-page__alert-close"
                                aria-label="Закрыть"
                            >
                                <i class="bi bi-x-lg"></i>
                            </button>

                        </div>

                    @endif


                    {{-- Errors --}}
                    @if ($errors->any())

                        <div class="profile-page__alert profile-page__alert--error">

                            <i class="bi bi-exclamation-circle"></i>

                            <div>

                                <strong>
                                    Проверьте данные
                                </strong>

                                @foreach ($errors->all() as $error)

                                    <span>
                                        {{ $error }}
                                    </span>

                                @endforeach

                            </div>

                            <button
                                type="button"
                                class="profile-page__alert-close"
                                aria-label="Закрыть"
                            >
                                <i class="bi bi-x-lg"></i>
                            </button>

                        </div>

                    @endif


                    {{-- Данные профиля --}}
                    <section class="profile-page__card">

                        <div class="profile-page__card-header">

                            <div class="profile-page__avatar">
                                {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                            </div>


                            <div class="profile-page__card-info">

                                <span class="profile-page__card-eyebrow">
                                    Ваш профиль
                                </span>

                                <h2 class="profile-page__card-title">
                                    Личные данные
                                </h2>

                                <p class="profile-page__card-description">
                                    Измените информацию, которая используется
                                    для оформления заказов.
                                </p>

                            </div>

                        </div>


                        <form
                            action="{{ route('account.profile.update') }}"
                            method="POST"
                            class="profile-page__form"
                        >

                            @csrf
                            @method('PUT')


                            {{-- Имя --}}
                            <div class="profile-page__form-group">

                                <label
                                    for="name"
                                    class="profile-page__form-label"
                                >
                                    Имя
                                </label>

                                <div class="profile-page__input-wrapper">

                                    <i class="bi bi-person profile-page__input-icon"></i>

                                    <input
                                        type="text"
                                        id="name"
                                        name="name"
                                        value="{{ old('name', $user->name) }}"
                                        class="profile-page__form-input @error('name') profile-page__form-input--error @enderror"
                                        autocomplete="name"
                                        required
                                    >

                                </div>

                                @error('name')

                                    <span class="profile-page__form-error">
                                        {{ $message }}
                                    </span>

                                @enderror

                            </div>


                            {{-- Телефон --}}
                            <div class="profile-page__form-group">

                                <label
                                    for="phone"
                                    class="profile-page__form-label"
                                >
                                    Телефон
                                </label>

                                <div class="profile-page__input-wrapper">

                                    <i class="bi bi-telephone profile-page__input-icon"></i>

                                    <input
                                        type="tel"
                                        id="phone"
                                        name="phone"
                                        value="{{ old('phone', $user->phone) }}"
                                        class="profile-page__form-input @error('phone') profile-page__form-input--error @enderror"
                                        autocomplete="tel"
                                        required
                                    >

                                </div>

                                @error('phone')

                                    <span class="profile-page__form-error">
                                        {{ $message }}
                                    </span>

                                @enderror

                            </div>


                            {{-- Email --}}
                            <div class="profile-page__form-group">

                                <label
                                    for="email"
                                    class="profile-page__form-label"
                                >
                                    Email
                                </label>

                                <div class="profile-page__input-wrapper">

                                    <i class="bi bi-envelope profile-page__input-icon"></i>

                                    <input
                                        type="email"
                                        id="email"
                                        name="email"
                                        value="{{ old('email', $user->email) }}"
                                        class="profile-page__form-input @error('email') profile-page__form-input--error @enderror"
                                        autocomplete="email"
                                        required
                                    >

                                </div>

                                @error('email')

                                    <span class="profile-page__form-error">
                                        {{ $message }}
                                    </span>

                                @enderror

                            </div>


                            {{-- Кнопки --}}
                            <div class="profile-page__form-footer">

                                <a
                                    href="{{ route('account.index') }}"
                                    class="profile-page__button profile-page__button--secondary"
                                >
                                    Отмена
                                </a>

                                <button
                                    type="submit"
                                    class="profile-page__button profile-page__button--primary"
                                >
                                    <i class="bi bi-check-lg"></i>

                                    <span>
                                        Сохранить изменения
                                    </span>
                                </button>

                            </div>

                        </form>

                    </section>

                </div>

            </div>

        </div>

    </div>

</main>

@endsection