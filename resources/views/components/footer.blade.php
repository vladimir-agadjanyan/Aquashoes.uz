<footer class="site-footer">
    {{-- Decorative elements --}}
    <div class="site-footer__decor site-footer__decor--starfish" aria-hidden="true">
        <img src="{{ Vite::asset('resources/images/decor/footer-starfish.png') }}" alt="">
    </div>

    <div class="site-footer__decor site-footer__decor--turtle" aria-hidden="true">
        <img src="{{ Vite::asset('resources/images/decor/footer-turtle.png') }}" alt="">
    </div>

    <div class="container">
        <div class="site-footer__main">

            {{-- Brand --}}
            <div class="site-footer__brand">
                <a href="{{ route('home') }}" class="site-footer__logo">
                    <img src="{{Storage::disk('public')->url(setting('logo_footer')) }}" alt="Aquashoes.uz">
                </a>

                <p class="site-footer__description">
                    Комфортная обувь для воды, спорта, отдыха и активного образа жизни.
                </p>

                <div class="site-footer__socials">
                    <a href="#" class="site-footer__social" aria-label="Telegram">
                        <i class="bi bi-telegram"></i>
                    </a>

                    <a href="#" class="site-footer__social" aria-label="Instagram">
                        <i class="bi bi-instagram"></i>
                    </a>
                </div>
            </div>

            {{-- Navigation --}}
            <nav class="site-footer__nav">
                <h3 class="site-footer__title">
                    Навигация
                </h3>

                <a href="{{ route('products.index') }}" class="site-footer__link">
                    Каталог
                </a>

                <a href="{{ url('/#delivery') }}" class="site-footer__link">
                    Доставка и оплата
                </a>

                <a href="{{ url('/#questions') }}" class="site-footer__link">
                    Вопросы
                </a>

                <a href="{{ route('contacts') }}" class="site-footer__link">
                    Контакты
                </a>
            </nav>

            {{-- Contacts --}}
            <div class="site-footer__contacts">
                <h3 class="site-footer__title">
                    Контакты
                </h3>

                <div class="site-footer__contact">
                    <i class="bi bi-geo-alt"></i>
                    <span>
                        {{ setting('address') }}
                    </span>
                </div>

                <div class="site-footer__contact">
                    <i class="bi bi-telephone"></i>
                    <a href="tel:{{ setting('phone') }}">
                        {{ setting('phone_text') }}
                    </a>
                </div>

                <div class="site-footer__contact">
                    <i class="bi bi-envelope"></i>
                    <a href="mailto:{{ setting('email') }}">
                        {{ setting('email') }}
                    </a>
                </div>

                <div class="site-footer__contact">
                    <i class="bi bi-clock"></i>
                    <span>
                        Ежедневно: 09:00–20:00
                    </span>
                </div>
            </div>

        </div>

        {{-- Bottom --}}
        <div class="site-footer__bottom">

            <div class="site-footer__copyright">
                © {{ date('Y') }} Aquashoes.uz. Все права защищены.
            </div>

            <div class="site-footer__legal">
                <a href="#">
                    Политика конфиденциальности
                </a>

                <a href="#">
                    Пользовательское соглашение
                </a>
            </div>

        </div>
    </div>
</footer>