<div class="cart-livewire">

    @if (!$cart || $cart->isEmpty())

        <div class="cart-empty">

            <div class="cart-empty__icon">
                <i class="bi bi-cart3"></i>
            </div>

            <h2>
                Корзина пуста
            </h2>

            <p>
                Добавьте понравившиеся аквашузы,
                чтобы оформить заказ.
            </p>

            <a
                href="{{ route('products.index') }}"
                class="cart-empty__button"
            >
                Перейти в каталог
                <i class="bi bi-arrow-right"></i>
            </a>

        </div>

    @else

        <div class="cart-layout">

            <section class="cart-items">

                <div class="cart-items__head">

                    <span>
                        Товар
                    </span>

                    <span>
                        Цена
                    </span>

                    <span>
                        Количество
                    </span>

                    <span>
                        Итого
                    </span>

                </div>


                @foreach ($cart->items as $item)

                    <article
                        class="cart-item"
                        wire:key="cart-item-{{ $item->id }}"
                    >

                        <div class="cart-item__product">

                            <a
                                href="{{ $item->productUrl }}"
                                class="cart-item__image"
                            >

                                @if ($item->imageUrl)

                                    <img
                                        src="{{ $item->imageUrl }}"
                                        alt="{{ $item->productName }}"
                                    >

                                @else

                                    <div class="cart-item__image-placeholder">
                                        <i class="bi bi-image"></i>
                                    </div>

                                @endif

                            </a>


                            <div class="cart-item__info">

                                @if ($item->categoryName)

                                    <div class="cart-item__category">
                                        {{ $item->categoryName }}
                                    </div>

                                @endif


                                <a
                                    href="{{ $item->productUrl }}"
                                    class="cart-item__title"
                                >
                                    {{ $item->productName }}
                                </a>


                                <div class="cart-item__attributes">

                                    <span>
                                        Цвет:
                                        {{ $item->colorName ?? '—' }}
                                    </span>

                                    <span>
                                        Размер:
                                        {{ $item->sizeName ?? '—' }}
                                    </span>

                                </div>


                                <button
                                    type="button"
                                    class="cart-item__remove"
                                    wire:click="remove({{ $item->id }})"
                                    wire:loading.attr="disabled"
                                    wire:target="remove({{ $item->id }})"
                                >
                                    <i class="bi bi-trash3"></i>
                                    Удалить
                                </button>

                            </div>

                        </div>


                        <div class="cart-item__price">

                            {{ $item->unitPriceFormatted }}
                            сум

                        </div>


                        <div class="cart-item__quantity">

                            <button
                                type="button"
                                class="cart-item__quantity-button"
                                wire:click="decrement({{ $item->id }})"
                                @disabled(! $item->canDecrement)
                            >
                                −
                            </button>


                            <span class="cart-item__quantity-value">
                                {{ $item->quantity }}
                            </span>


                            <button
                                type="button"
                                class="cart-item__quantity-button"
                                wire:click="increment({{ $item->id }})"
                                @disabled(! $item->canIncrement)
                            >
                                +
                            </button>

                        </div>


                        <div class="cart-item__total">

                            {{ $item->itemTotalFormatted }}
                            сум

                        </div>

                    </article>

                @endforeach


                <div class="cart-items__footer">

                    <a
                        href="{{ route('products.index') }}"
                        class="cart-continue"
                    >
                        <i class="bi bi-arrow-left"></i>

                        <span>
                            Продолжить покупки
                        </span>
                    </a>

                </div>

            </section>


            <aside class="cart-summary">

                <div class="cart-summary__body">

                    <h2 class="cart-summary__title">
                        Ваш заказ
                    </h2>


                    <div class="cart-summary__row">

                        <span>
                            {{ $cart->quantity }}
                            {{ $cart->quantityLabel }}
                        </span>

                        <strong>
                            {{ $cart->totalFormatted }}
                            сум
                        </strong>

                    </div>


                    <div class="cart-summary__row">

                        <span>
                            Доставка
                        </span>

                        <strong>
                            Бесплатно
                        </strong>

                    </div>


                    <div class="cart-summary__divider"></div>


                    <div class="cart-summary__total">

                        <span>
                            Итого
                        </span>

                        <strong>
                            {{ $cart->totalFormatted }}
                            сум
                        </strong>

                    </div>


                    <a
                        href="{{ route('checkout') }}"
                        class="cart-checkout"
                    >
                        <span>
                            Оформить заказ
                        </span>

                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>


                <div class="cart-summary__security">

                    <i class="bi bi-shield-check"></i>

                    <div>

                        <strong>
                            Безопасная оплата
                        </strong>

                        <span>
                            Ваши данные под защитой
                        </span>

                    </div>

                </div>

            </aside>

        </div>


        <section class="cart-benefits">

            <div class="cart-benefit">

                <i class="bi bi-truck"></i>

                <div>

                    <strong>
                        БЫСТРАЯ
                    </strong>

                    <span>
                        ДОСТАВКА
                    </span>

                </div>

            </div>


            <div class="cart-benefit">

                <i class="bi bi-credit-card"></i>

                <div>

                    <strong>
                        ОПЛАТА ПРИ
                    </strong>

                    <span>
                        ПОЛУЧЕНИИ
                    </span>

                </div>

            </div>


            <div class="cart-benefit">

                <i class="bi bi-arrow-repeat"></i>

                <div>

                    <strong>
                        ВОЗВРАТ И ОБМЕН
                    </strong>

                    <span>
                        В ТЕЧЕНИЕ 14 ДНЕЙ
                    </span>

                </div>

            </div>


            <div class="cart-benefit">

                <i class="bi bi-shield-check"></i>

                <div>

                    <strong>
                        ТОЛЬКО ОРИГИНАЛЬНАЯ
                    </strong>

                    <span>
                        ПРОДУКЦИЯ
                    </span>

                </div>

            </div>


            <div class="cart-benefit">

                <i class="bi bi-headset"></i>

                <div>

                    <strong>
                        ПОДДЕРЖКА
                    </strong>

                    <span>
                        24/7
                    </span>

                </div>

            </div>

        </section>

    @endif

</div>