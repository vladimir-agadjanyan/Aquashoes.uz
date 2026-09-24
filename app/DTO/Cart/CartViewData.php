<?php

namespace App\DTO\Cart;

final readonly class CartViewData
{
    /**
     * @param  CartItemViewData[]  $items
     */
    public function __construct(
        public array $items,
        public int $quantity,
        public string $totalFormatted,
        public string $quantityLabel,
    ) {}

    public function isEmpty(): bool
    {
        return $this->items === [];
    }
}
