@extends('layouts.app')

@section('content')

<main class="login-page register-page">

    <div class="login-page__background">

        <div class="login-page__wave login-page__wave--one"></div>
        <div class="login-page__wave login-page__wave--two"></div>
        <div class="login-page__wave login-page__wave--three"></div>

        <div class="login-page__shell">
            <img
                src="{{ Vite::asset('resources/images/decor/shell_login.png') }}"
                alt=""
            >
        </div>

        <div class="login-page__brand">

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

        <div class="login-page__slogan">

            <span>
                Ближе к воде
            </span>

            <span>
                Ближе к себе
            </span>

            <div class="login-page__slogan-line"></div>

        </div>

    </div>

    <div class="container">

        <div class="login-page__content">

            <section class="login-page__card">

                <div class="login-page__card-header">

                    <span class="login-page__eyebrow">
                        Добро пожаловать
                    </span>

                    <h1 class="login-page__title">
                        Регистрация
                    </h1>

                    <p class="login-page__description">
                        Создайте аккаунт, чтобы оформлять
                        заказы и управлять своими данными.
                    </p>

                </div>

                <form
                    method="POST"
                    action="{{ route('register.store') }}"
                    class="login-page__form"
                >
                    @csrf

                    {{-- Имя --}}

                    <div class="login-page__form-group">

                        <label
                            for="name"
                            class="login-page__form-label"
                        >
                            Имя
                        </label>

                        <div class="login-page__input-wrapper">

                            <i class="bi bi-person login-page__input-icon"></i>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                class="login-page__form-input @error('name') login-page__form-input--error @enderror"
                                autocomplete="name"
                                placeholder="Введите имя"
                                required
                                autofocus
                            >

                        </div>

                        @error('name')
                            <span class="login-page__form-error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>

                    {{-- Email --}}

                    <div class="login-page__form-group">

                        <label
                            for="email"
                            class="login-page__form-label"
                        >
                            Email
                        </label>

                        <div class="login-page__input-wrapper">

                            <i class="bi bi-envelope login-page__input-icon"></i>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="login-page__form-input @error('email') login-page__form-input--error @enderror"
                                autocomplete="email"
                                placeholder="Введите email"
                                required
                            >

                        </div>

                        @error('email')
                            <span class="login-page__form-error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>

                    {{-- Телефон --}}

                    <div class="login-page__form-group">

                        <label
                            for="phone"
                            class="login-page__form-label"
                        >
                            Телефон
                        </label>

                        <div class="login-page__input-wrapper">

                            <i class="bi bi-telephone login-page__input-icon"></i>

                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                value="{{ old('phone') }}"
                                class="login-page__form-input @error('phone') login-page__form-input--error @enderror"
                                autocomplete="tel"
                                placeholder="+998 __ ___ __ __"
                                required
                            >

                        </div>

                        @error('phone')
                            <span class="login-page__form-error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>

                    {{-- Пароль --}}

                    <div class="login-page__form-group">

                        <label
                            for="password"
                            class="login-page__form-label"
                        >
                            Пароль
                        </label>

                        <div class="login-page__input-wrapper">

                            <i class="bi bi-lock login-page__input-icon"></i>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="login-page__form-input @error('password') login-page__form-input--error @enderror"
                                autocomplete="new-password"
                                placeholder="Введите пароль"
                                required
                            >

                            <button
                                type="button"
                                class="login-page__password-toggle"
                                aria-label="Показать пароль"
                            >
                                <i class="bi bi-eye"></i>
                            </button>

                        </div>

                        @error('password')
                            <span class="login-page__form-error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>

                    {{-- Подтверждение пароля --}}

                    <div class="login-page__form-group">

                        <label
                            for="password_confirmation"
                            class="login-page__form-label"
                        >
                            Подтвердите пароль
                        </label>

                        <div class="login-page__input-wrapper">

                            <i class="bi bi-lock-fill login-page__input-icon"></i>

                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="login-page__form-input"
                                autocomplete="new-password"
                                placeholder="Повторите пароль"
                                required
                            >

                            <button
                                type="button"
                                class="login-page__password-toggle"
                                aria-label="Показать пароль"
                            >
                                <i class="bi bi-eye"></i>
                            </button>

                        </div>

                    </div>

                    {{-- Submit --}}

                    <button
                        type="submit"
                        class="login-page__submit"
                    >
                        <span>
                            Зарегистрироваться
                        </span>

                        <i class="bi bi-arrow-right"></i>
                    </button>

                </form>

                <div class="login-page__register">

                    <span>
                        Уже есть аккаунт?
                    </span>

                    <a href="{{ route('login') }}">
                        Войти
                    </a>

                </div>

            </section>

        </div>

    </div>

</main>

@endsection