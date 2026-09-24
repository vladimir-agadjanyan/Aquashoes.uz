<?php

namespace App\DTO\Cart;

readonly class AddCartItemData
{
    public function __construct(
        public int $productVariantId,
        public int $quantity,
    ) {}
}
