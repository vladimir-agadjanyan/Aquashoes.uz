<?php

namespace App\DTO\Cart;

final readonly class CartItemViewData
{
    public function __construct(
        public int $id,
        public int $productVariantId,
        public string $productUrl,
        public ?string $imageUrl,
        public string $productName,
        public ?string $categoryName,
        public ?string $colorName,
        public ?string $sizeName,
        public int $quantity,
        public int $stock,
        public string $unitPriceFormatted,
        public string $itemTotalFormatted,
        public bool $canIncrement,
        public bool $canDecrement,
    ) {}
}
