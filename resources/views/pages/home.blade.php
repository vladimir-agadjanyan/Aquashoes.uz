@extends('layouts.app')

@section('content')

<main class="home-page">

    {{-- =========================================================
        HERO
    ========================================================== --}}
    <section class="home-hero">
        <div class="container">
            <div class="home-hero__inner">
                <div class="home-hero__content">
                    <h1 class="home-hero__title">
                        АКВАШУЗЫ ДЛЯ ВОДЫ,<br>
                        ПЛЯЖА И СПОРТА
                    </h1>

                    <div class="home-hero__city">
                        в Ташкенте
                    </div>

                    <p class="home-hero__description">
                        Лёгкие, удобные и нескользящие аквашузы
                        для взрослых и детей. Идеальны для моря,
                        бассейна, пляжа и спортзала.
                    </p>

                    <div class="home-hero__actions">

                        <a href="#categories" class="home-button home-button--primary">
                            <span>Перейти в каталог</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>

                        <a href="#categories" class="home-hero__secondary-link">
                            <span>Смотреть новинки</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>

                    </div>

                </div>


                <div class="home-hero__visual">

                    <div class="home-hero__photo">
                        <div class="home-hero__tape"></div>
                        <img src="{{ Vite::asset('resources/images/home/hero_aquashoes.png') }}" alt="Аквашузы Aquashoes">
                    </div>

                    <div class="home-hero__rating">

                        <strong>4.8</strong>

                        <div class="home-hero__rating-stars">
                            ★★★★★
                        </div>

                        <span>рейтинг</span>

                    </div>


                    <div class="home-hero__customers">

                        <strong>1000+</strong>

                        <span>
                            довольных<br>
                            клиентов
                        </span>

                    </div>


                    <div class="home-hero__shell">
                        <img src="{{ Vite::asset('resources/images/decor/shell_login.png') }}" alt="">
                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================================
        BENEFITS
    ========================================================== --}}

    <section class="home-benefits">

        <div class="container">

            <div class="home-benefits__inner">

                <div class="home-benefit">

                    <i class="bi bi-truck"></i>

                    <div>
                        <strong>БЫСТРАЯ</strong>
                        <span>ДОСТАВКА</span>
                    </div>

                </div>


                <div class="home-benefit">

                    <i class="bi bi-credit-card"></i>

                    <div>
                        <strong>ОПЛАТА ПРИ</strong>
                        <span>ПОЛУЧЕНИИ</span>
                    </div>

                </div>


                <div class="home-benefit">

                    <i class="bi bi-arrow-repeat"></i>

                    <div>
                        <strong>ВОЗВРАТ И ОБМЕН</strong>
                        <span>В ТЕЧЕНИЕ 14 ДНЕЙ</span>
                    </div>

                </div>


                <div class="home-benefit">

                    <i class="bi bi-shield-check"></i>

                    <div>
                        <strong>ТОЛЬКО ОРИГИНАЛЬНАЯ</strong>
                        <span>ПРОДУКЦИЯ</span>
                    </div>

                </div>


                <div class="home-benefit">

                    <i class="bi bi-headset"></i>

                    <div>
                        <strong>ПОДДЕРЖКА</strong>
                        <span>24/7</span>
                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================================
        FEATURES
    ========================================================== --}}

    <section class="home-features">

        <div class="container">

            <div class="home-features__inner">


                {{-- Левая часть --}}
                <div class="home-features__intro">

                    <div class="home-features__intro-title">
                        аквашузы, которые
                    </div>

                    <h2 class="home-features__title">
                        делают каждый<br>
                        шаг увереннее
                    </h2>

                    <div class="home-features__bubble">
                        твои приключения<br>
                        начинаются здесь!
                    </div>

                </div>


                {{-- Преимущества --}}

                <div class="home-features__grid">
                    <article class="home-feature">
                        <div class="home-feature__icon">
                            <i class="bi bi-water"></i>
                        </div>

                        <div>
                            <h3>Для воды и суши</h3>

                            <p>
                                Идеальны для моря,
                                бассейна, пляжа
                                и спортзала
                            </p>
                        </div>

                    </article>


                    <article class="home-feature">
                        <div class="home-feature__icon">
                            <i class="bi bi-person-walking"></i>
                        </div>

                        <div>
                            <h3>Нескользящая подошва</h3>

                            <p>
                                Отличное сцепление
                                на мокрых и скользких
                                поверхностях
                            </p>
                        </div>

                    </article>


                    <article class="home-feature">
                        <div class="home-feature__icon">
                            <i class="bi bi-feather"></i>
                        </div>

                        <div>
                            <h3>Лёгкие и удобные</h3>

                            <p>
                                Не ощущаются на ноге,
                                быстро сохнут,
                                не натирают
                            </p>
                        </div>

                    </article>


                    <article class="home-feature">
                        <div class="home-feature__icon">
                            <i class="bi bi-shield-check"></i>
                        </div>

                        <div>
                            <h3>Защита стопы</h3>

                            <p>
                                Защищают от острых
                                камней, кораллов
                                и горячего песка
                            </p>
                        </div>

                    </article>


                    <article class="home-feature">
                        <div class="home-feature__icon">
                            <i class="bi bi-wind"></i>
                        </div>

                        <div>
                            <h3>Дышащий материал</h3>

                            <p>
                                Обеспечивает
                                комфорт и вентиляцию
                                в течение дня
                            </p>
                        </div>

                    </article>


                    <article class="home-feature">
                        <div class="home-feature__icon">
                            <i class="bi bi-people"></i>
                        </div>

                        <div>
                            <h3>Подходит всем</h3>

                            <p>
                                Мужские, женские
                                и детские модели
                                в наличии
                            </p>
                        </div>

                    </article>


                    <article class="home-feature">
                        <div class="home-feature__icon">
                            <i class="bi bi-star"></i>
                        </div>

                        <div>
                            <h3>Стильный дизайн</h3>

                            <p>
                                Современные цвета
                                и форма на любой
                                вкус
                            </p>
                        </div>

                    </article>


                    <article class="home-feature">
                        <div class="home-feature__icon">
                            <i class="bi bi-bag"></i>
                        </div>

                        <div>
                            <h3>Легко взять с собой</h3>

                            <p>
                                Компактные, не занимают
                                место в сумке или
                                рюкзаке
                            </p>
                        </div>

                    </article>


                    <article class="home-feature">
                        <div class="home-feature__icon">
                            <i class="bi bi-gift"></i>
                        </div>

                        <div>
                            <h3>Отличный подарок</h3>

                            <p>
                                Практичный подарок
                                для путешествий
                                и активного отдыха
                            </p>
                        </div>

                    </article>

                </div>

                {{-- Декорации --}}
                <div class="home-features__seaweed home-features__seaweed--left">
                    <img src="{{ Vite::asset('resources/images/home/seaweed.png') }}" alt="">
                </div>

                <div class="home-features__starfish">
                    <img src="{{ Vite::asset('resources/images/home/starfish.png') }}" alt="">
                </div>

                <div class="home-features__jellyfish">
                    <img src="{{ Vite::asset('resources/images/home/jellyfish.png') }}" alt="">
                </div>

                <div class="home-features__seaweed home-features__seaweed--right">
                    <img src="{{ Vite::asset('resources/images/home/seaweed.png') }}" alt="">
                </div>

            </div>

        </div>

    </section>


    {{-- =========================================================
        STATS
    ========================================================== --}}

    <section class="home-stats">

        <div class="container">

            <div class="home-stats__inner">


                <div class="home-stats__decoration">
                    <img src="{{ Vite::asset('resources/images/home/seaweed.png') }}" alt="">
                </div>


                <div class="home-stat">

                    <i class="bi bi-calendar3"></i>

                    <strong>7 дней</strong>

                    <span>
                        на возврат<br>
                        и обмен
                    </span>

                </div>


                <div class="home-stat">

                    <i class="bi bi-lightning"></i>

                    <strong>5000+</strong>

                    <span>
                        проданных пар
                    </span>

                </div>


                <div class="home-stat">

                    <i class="bi bi-people"></i>

                    <strong>98%</strong>

                    <span>
                        клиентов довольны<br>
                        нашей продукцией
                    </span>

                </div>


                <div class="home-stat">

                    <i class="bi bi-shield-check"></i>

                    <strong>1 год</strong>

                    <span>
                        гарантии<br>
                        на качество
                    </span>

                </div>


                <div class="home-stat">

                    <i class="bi bi-infinity"></i>

                    <strong>Без предоплаты</strong>

                    <span>
                        оплата при получении
                    </span>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================================
        CATEGORIES
    ========================================================== --}}

    <section class="home-categories" id="categories">
        <div class="container">
            <div class="home-section-heading">

                <div>

                    <div class="home-section-heading__eyebrow">
                        популярные категории
                    </div>

                    <h2 class="home-section-heading__title">
                        Найдите свою пару
                    </h2>

                </div>


                <a href="#" class="home-section-heading__link">
                    <span>Смотреть все модели</span>
                    <i class="bi bi-arrow-right"></i>
                </a>

            </div>


            <div class="home-categories__grid">


                {{-- Мужские --}}
                <a href="#" class="home-category">

                    <div class="home-category__image">
                        <img src="{{ Vite::asset('resources/images/home/categoty-men.png') }}" alt="Аквашузы для мужчин">
                    </div>

                    <div class="home-category__content">

                        <span class="home-category__eyebrow">
                            МУЖСКИЕ МОДЕЛИ
                        </span>

                        <h3>
                            Аквашузы для мужчин
                        </h3>

                        <p>
                            Комфорт и защита
                            в любых условиях
                        </p>

                        <span class="home-category__arrow">
                            <i class="bi bi-arrow-right"></i>
                        </span>

                    </div>

                </a>


                {{-- Женские --}}

                <a href="#" class="home-category">

                    <div class="home-category__image">
                        <img src="{{ Vite::asset('resources/images/home/category-women.png') }}" alt="Аквашузы для женщин">
                    </div>

                    <div class="home-category__content">

                        <span class="home-category__eyebrow">
                            ЖЕНСКИЕ МОДЕЛИ
                        </span>

                        <h3>
                            Аквашузы для женщин
                        </h3>

                        <p>
                            Лёгкость и стиль
                            на пляже и в воде
                        </p>

                        <span class="home-category__arrow">
                            <i class="bi bi-arrow-right"></i>
                        </span>

                    </div>

                </a>


                {{-- Детские --}}

                <a href="#" class="home-category">

                    <div class="home-category__image">
                        <img src="{{ Vite::asset('resources/images/home/category-kids.png') }}" alt="Аквашузы для детей">
                    </div>

                    <div class="home-category__content">

                        <span class="home-category__eyebrow">
                            ДЕТСКИЕ МОДЕЛИ
                        </span>

                        <h3>
                            Аквашузы для детей
                        </h3>

                        <p>
                            Безопасность и комфорт
                            для маленьких ножек
                        </p>

                        <span class="home-category__arrow">
                            <i class="bi bi-arrow-right"></i>
                        </span>

                    </div>

                </a>


                {{-- Спорт --}}

                <a href="#" class="home-category">

                    <div class="home-category__image">

                        <img src="{{ Vite::asset('resources/images/home/category-sport.png') }}" alt="Аквашузы для спорта">

                    </div>

                    <div class="home-category__content">

                        <span class="home-category__eyebrow">
                            ДЛЯ СПОРТА И ЗАЛА
                        </span>

                        <h3>
                            Аквашузы для спорта
                        </h3>

                        <p>
                            Отличный выбор для
                            зала, йоги и фитнеса
                        </p>

                        <span class="home-category__arrow">
                            <i class="bi bi-arrow-right"></i>
                        </span>

                    </div>

                </a>


            </div>


            {{-- Маленькая декоративная морская звезда --}}

            <div class="home-categories__starfish">
                <img src="{{ Vite::asset('resources/images/home/starfish.png') }}" alt="">
            </div>

        </div>

    </section>


    {{-- =========================================================
        HOW WE WORK
    ========================================================== --}}
    <section class="home-how">
        <div class="container">
            <div class="home-how__inner">
                <div class="home-how__intro">
                    <div class="home-how__eyebrow">
                        как мы работаем
                    </div>
                    {{-- <h2 class="home-how__title">
                        Просто, быстро<br>
                        и надёжно!
                    </h2> --}}
                    <div class="home-how__turtle">
                        <img src="{{ Vite::asset('resources/images/home/turtele.png') }}" alt="">
                    </div>

                </div>

                <div class="home-how__steps">
                    {{-- 01 --}}

                    <article class="home-step">

                        <span class="home-step__number">
                            01
                        </span>

                        <div class="home-step__icon">
                            <i class="bi bi-bag"></i>
                        </div>

                        <h3>
                            Выбор модели
                        </h3>

                        <p>
                            Вы выбираете аквашузы
                            и оформляете заказ
                        </p>

                        <i class="bi bi-arrow-right home-step__arrow"></i>

                    </article>


                    {{-- 02 --}}

                    <article class="home-step">

                        <span class="home-step__number">
                            02
                        </span>

                        <div class="home-step__icon">
                            <i class="bi bi-file-earmark-text"></i>
                        </div>

                        <h3>
                            Подтверждение
                        </h3>

                        <p>
                            Мы связываемся
                            с вами для подтверждения
                        </p>

                        <i class="bi bi-arrow-right home-step__arrow"></i>

                    </article>


                    {{-- 03 --}}

                    <article class="home-step">

                        <span class="home-step__number">
                            03
                        </span>

                        <div class="home-step__icon">
                            <i class="bi bi-box-seam"></i>
                        </div>

                        <h3>
                            Доставка
                        </h3>

                        <p>
                            Быстрая доставка
                            по Ташкенту
                            и Узбекистану
                        </p>

                        <i class="bi bi-arrow-right home-step__arrow"></i>

                    </article>


                    {{-- 04 --}}

                    <article class="home-step">

                        <span class="home-step__number">
                            04
                        </span>

                        <div class="home-step__icon">
                            <i class="bi bi-person-check"></i>
                        </div>

                        <h3>
                            Получение
                        </h3>

                        <p>
                            Вы получаете заказ
                            и примеряете
                            на месте
                        </p>

                        <i class="bi bi-arrow-right home-step__arrow"></i>

                    </article>


                    {{-- 05 --}}

                    <article class="home-step">

                        <span class="home-step__number">
                            05
                        </span>

                        <div class="home-step__icon">
                            <i class="bi bi-emoji-smile"></i>
                        </div>

                        <h3>
                            Наслаждение
                        </h3>

                        <p>
                            Носите с комфортом
                            и наслаждайтесь
                            каждым шагом
                        </p>

                    </article>


                </div>


                <div class="home-how__bubble">
                    Быстро, просто<br>
                    и надёжно!
                </div>


                <div class="home-how__seaweed">
                    <img src="{{ Vite::asset('resources/images/home/seaweed.png') }}" alt="">
                </div>

            </div>

        </div>

    </section>


</main>

@endsection