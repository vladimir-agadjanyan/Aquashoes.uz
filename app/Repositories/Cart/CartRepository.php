<?php

namespace App\Repositories\Cart;

use App\Models\Cart;

class CartRepository
{
    public function __construct(
        private readonly Cart $cart
    ) {}

    public function findByUserId(int $userId): ?Cart
    {
        return $this->cart
            ->newQuery()
            ->where('user_id', $userId)
            ->first();
    }

    public function create(int $userId): Cart
    {
        return $this->cart->create([
            'user_id' => $userId,
        ]);
    }

    public function findWithItems(int $cartId): ?Cart
    {
        return $this->cart
            ->newQuery()
            ->with([
                'items' => function ($query) {
                    $query->orderBy('id');
                },

                'items.productVariant.product.translations',
                'items.productVariant.product.category.translations',
                'items.productVariant.product.prices',
                'items.productVariant.product.media',
                'items.productVariant.productColor.translations',
                'items.productVariant.productSize',
            ])
            ->find($cartId);
    }

    public function getQuantityByUserId(int $userId): int
    {
        return (int) $this->cart
            ->newQuery()
            ->where('user_id', $userId)
            ->withSum('items', 'quantity')
            ->value('items_sum_quantity');
    }
}
