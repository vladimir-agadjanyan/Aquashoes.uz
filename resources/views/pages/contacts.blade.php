@extends('layouts.app')

@section('title', 'Контакты — Aquashoes.uz')
@section('description', 'Свяжитесь с Aquashoes.uz. Адрес, телефон, email и время работы.')

@section('content')

    @if (session('success'))
        <div class="contacts-alert contacts-alert--success">
            <i class="bi bi-check-circle"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="contacts-alert contacts-alert--error">
            <i class="bi bi-exclamation-circle"></i>

            <div>
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    <main class="contacts-page" id="main-content">
        <section class="contacts-hero">
            <div class="container">
                <nav class="contacts-breadcrumbs" aria-label="Хлебные крошки">
                    <a href="{{ route('home') }}">Главная</a>
                    <i class="bi bi-arrow-right"></i>
                    <span>Контакты</span>
                </nav>

                <div class="contacts-hero__content">
                    <div>
                        <span class="contacts-hero__eyebrow">
                            всегда на связи
                        </span>

                        <h1 class="contacts-hero__title">
                            КОНТАКТЫ
                        </h1>

                        <p class="contacts-hero__description">
                            Мы всегда на связи и рады помочь!
                        </p>
                    </div>

                    <div class="contacts-hero__decor" aria-hidden="true">
                        <img src="{{ Vite::asset('resources/images/decor/web_shell.png') }}" class="contacts-hero__shell" alt="">
                        <img src="{{ Vite::asset('resources/images/decor/star.png') }}" class="contacts-hero__star" alt="">
                    </div>
                </div>

                <div class="contacts-layout">
                    <section class="contacts-info">
                        <div class="contacts-info__item">
                            <i class="bi bi-geo-alt"></i>

                            <div>
                                <strong>Адрес магазина</strong>
                                <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode(setting('address', 'Ташкент')) }}" target="_blank" rel="noopener noreferrer">
                                    {{ setting('address', 'Ташкент') }}
                                </a>
                            </div>
                        </div>

                        <div class="contacts-info__item">
                            <i class="bi bi-telephone"></i>

                            <div>
                                <strong>Телефон</strong>
                                <a href="tel:{{ setting('phone') }}">
                                    {{ setting('phone_text') }}
                                </a>
                            </div>
                        </div>

                        <div class="contacts-info__item">
                            <i class="bi bi-envelope"></i>

                            <div>
                                <strong>Email</strong>
                                <a href="mailto:{{ setting('email', 'info@aquashoes.uz') }}">
                                    {{ setting('email', 'info@aquashoes.uz') }}
                                </a>
                            </div>
                        </div>

                        <div class="contacts-info__item">
                            <i class="bi bi-clock"></i>

                            <div>
                                <strong>Режим работы</strong>
                                <p>
                                    {{ setting('work_hours', 'Пн — Вс: 09:00 — 20:00') }}
                                </p>
                            </div>
                        </div>

                        <div class="contacts-info__socials">
                            <strong>Мы в соцсетях</strong>

                            <div>
                                <a href="{{ setting('telegram', '#') }}" target="_blank" rel="noopener noreferrer" aria-label="Telegram">
                                    <i class="bi bi-telegram"></i>
                                </a>

                                <a href="{{ setting('instagram', '#') }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                                    <i class="bi bi-instagram"></i>
                                </a>

                                <a href="{{ setting('facebook', '#') }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                                    <i class="bi bi-facebook"></i>
                                </a>
                            </div>
                        </div>
                    </section>

                    <section class="contacts-map">
                        <iframe
                            src="https://www.google.com/maps?q={{ urlencode(setting('address', 'Ташкент')) }}&output=embed"
                            loading="lazy"
                            allowfullscreen
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Карта с адресом Aquashoes.uz"
                        ></iframe>

                        <div class="contacts-map__label">
                            <i class="bi bi-geo-alt-fill"></i>

                            <div>
                                <strong>Aquashoes.uz</strong>
                                <span>{{ setting('address', 'Ташкент') }}</span>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </section>

        <section class="contacts-question">
            <div class="container">
                <div class="contacts-question__inner">
                    <div class="contacts-question__content">
                        <h2>
                            Остались<br>
                            вопросы?
                        </h2>

                        <p>
                            Отправьте нам сообщение,
                            и мы свяжемся с вами
                            в ближайшее время.
                        </p>

                        <img src="{{ Vite::asset('resources/images/home/turtele.png') }}" class="contacts-question__turtle" alt="">
                    </div>
                    <form class="contacts-form" action="{{ route('contacts.store') }}" method="POST">
                        @csrf
                        <div class="contacts-form__row">
                            <input type="text" name="name" placeholder="Ваше имя" required>
                            <input type="text" name="contact" placeholder="Телефон или Email" required>
                        </div>

                        <input type="text" name="subject" placeholder="Тема сообщения" required>

                        <textarea name="message" placeholder="Сообщение" rows="4" required></textarea>

                        <div class="contacts-form__bottom">
                            <button type="submit">
                                <span>Отправить сообщение</span>
                                <i class="bi bi-arrow-right"></i>
                            </button>

                            <small>
                                <i class="bi bi-lock"></i>
                                Нажимая на кнопку, вы соглашаетесь
                                с политикой обработки данных
                            </small>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        <section class="contacts-benefits">
            <div class="container">
                <div class="contacts-benefits__grid">

                    <div class="contacts-benefit">
                        <i class="bi bi-truck"></i>

                        <div>
                            <strong>Быстрая</strong>
                            <span>доставка</span>
                        </div>
                    </div>

                    <div class="contacts-benefit">
                        <i class="bi bi-credit-card"></i>

                        <div>
                            <strong>Оплата при</strong>
                            <span>получении</span>
                        </div>
                    </div>

                    <div class="contacts-benefit">
                        <i class="bi bi-arrow-repeat"></i>

                        <div>
                            <strong>Возврат и обмен</strong>
                            <span>в течение 14 дней</span>
                        </div>
                    </div>

                    <div class="contacts-benefit">
                        <i class="bi bi-shield-check"></i>

                        <div>
                            <strong>Только оригинальная</strong>
                            <span>продукция</span>
                        </div>
                    </div>

                    <div class="contacts-benefit">
                        <i class="bi bi-headset"></i>

                        <div>
                            <strong>Поддержка</strong>
                            <span>24/7</span>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </main>
@endsection