<article class="product-card">

    <div class="product-card-image">

        @if ($mainImage)
            <img
                src="{{ asset('storage/' . $mainImage->path) }}"
                alt="{{ $translation?->name }}"
            >
        @endif

    </div>

    <div class="product-card-body">

        <h2 class="product-card-title">
            {{ $translation?->name }}
        </h2>

        <p class="product-card-description">
            {{ strip_tags($translation?->description ?? '') }}
        </p>

        <div class="product-card-bottom">

            <strong class="product-card-price">
                @if ($price)
                    {{ number_format(
                        $price->sale_price ?? $price->price,
                        0,
                        '.',
                        ' '
                    ) }} сум
                @else
                    Цена уточняется
                @endif
            </strong>

            <div class="product-card-actions">

                <button
                    type="button"
                    class="product-card-cart"
                >
                    В корзину
                </button>

                <button
                    type="button"
                    class="product-card-favorite"
                    aria-label="Добавить в избранное"
                >
                    ♡
                </button>

            </div>

        </div>

    </div>

</article>