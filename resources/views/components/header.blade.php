<header class="site-header">
    <div class="container">
        <div class="site-header__inner">

            {{-- Logo --}}
            <a href="{{ url('/') }}" class="site-header__logo">
                <img src="{{ Vite::asset('resources/images/logo/logo.png') }}" alt="Aquashoes.uz">
            </a>

            {{-- Navigation --}}
            <nav class="site-header__nav">
                <a href="{{ route('products.index') }}" class="site-header__link">
                    Каталог
                </a>

                <a href="#delivery" class="site-header__link">
                    Доставка и оплата
                </a>

                <a href="#about" class="site-header__link">
                    О нас
                </a>

                <a href="#reviews" class="site-header__link">
                    Отзывы
                </a>

                <a href="#questions" class="site-header__link">
                    Вопросы
                </a>
            </nav>


            {{-- Actions --}}
            <div class="site-header__actions">

                {{-- Language --}}
                <button type="button" class="site-header__language">
                    <span>RU</span>
                    <i class="bi bi-chevron-down"></i>
                </button>

                {{-- Guest --}}
                @guest
                    <a href="{{ route('login') }}" class="site-header__action">
                        <i class="bi bi-person"></i>
                        <span>Войти</span>
                    </a>
                @endguest

                {{-- Authenticated user --}}
                @auth
                    <div class="dropdown site-header__dropdown">
                        <button class="site-header__user dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person"></i>
                            <span>
                                {{ auth()->user()->name }}
                            </span>
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end site-header__dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="{{ route('account.index') }}">
                                    <i class="bi bi-person-circle"></i>
                                    Личный кабинет
                                </a>
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf

                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right"></i>
                                        Выйти
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endauth

                {{-- Cart --}}
                <a href="{{ route('cart.index') }}" class="site-header__cart">
                    <i class="bi bi-cart3"></i>
                    <span class="site-header__cart-count">
                        {{ $cartQuantity }}
                    </span>
                </a>

            </div>

        </div>
    </div>
</header>