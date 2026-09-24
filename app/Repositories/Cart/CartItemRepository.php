<?php

namespace App\Repositories\Cart;

use App\Models\CartItem;

class CartItemRepository
{
    public function __construct(
        private readonly CartItem $cartItem
    ) {}

    public function findByCartAndVariant(int $cartId, int $productVariantId): ?CartItem
    {
        return $this->cartItem
            ->newQuery()
            ->where('cart_id', $cartId)
            ->where('product_variant_id', $productVariantId)
            ->first();
    }

    public function create(int $cartId, int $productVariantId, int $quantity): CartItem
    {
        return $this->cartItem->create([
            'cart_id' => $cartId,
            'product_variant_id' => $productVariantId,
            'quantity' => $quantity,
        ]);
    }

    public function find(int $id): ?CartItem
    {
        return $this->cartItem
            ->newQuery()
            ->find($id);
    }

    public function updateQuantity(CartItem $cartItem, int $quantity): CartItem
    {
        $cartItem->update([
            'quantity' => $quantity,
        ]);

        return $cartItem->refresh();
    }

    public function delete(CartItem $cartItem): void
    {
        $cartItem->delete();
    }

    public function deleteByCartId(int $cartId): void
    {
        $this->cartItem
            ->newQuery()
            ->where('cart_id', $cartId)
            ->delete();
    }
}
