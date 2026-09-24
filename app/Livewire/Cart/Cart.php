<?php

namespace App\Livewire\Cart;

use App\DTO\Cart\UpdateCartItemData;
use App\Repositories\Cart\CartItemRepository;
use App\Services\Cart\CartService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Livewire\Component;

class Cart extends Component
{
    public function increment(int $cartItemId): void
    {
        $cartItem = app(CartItemRepository::class)
            ->find($cartItemId);

        if (! $cartItem) {
            return;
        }

        $cartItem->loadMissing('productVariant');

        if ($cartItem->quantity >= $cartItem->productVariant->stock) {
            return;
        }

        $data = new UpdateCartItemData(
            quantity: $cartItem->quantity + 1,
        );

        app(CartService::class)->updateQuantity(
            Auth::user()->id,
            $cartItem,
            $data,
        );
    }

    public function decrement(int $cartItemId): void
    {
        $cartItem = app(CartItemRepository::class)
            ->find($cartItemId);

        if (! $cartItem) {
            return;
        }

        if ($cartItem->quantity <= 1) {
            return;
        }

        $data = new UpdateCartItemData(
            quantity: $cartItem->quantity - 1,
        );

        app(CartService::class)->updateQuantity(
            Auth::user()->id,
            $cartItem,
            $data,
        );
    }

    public function remove(int $cartItemId): void
    {
        $cartItem = app(CartItemRepository::class)
            ->find($cartItemId);

        if (! $cartItem) {
            return;
        }

        app(CartService::class)->removeItem(
            Auth::user()->id,
            $cartItem,
        );
    }

    public function render(): View
    {
        $cart = app(CartService::class)
            ->getCartViewData(Auth::user()->id);

        return view('livewire.cart.cart', [
            'cart' => $cart,
        ]);
    }
}
