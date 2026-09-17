<?php

namespace App\Services\Cart;

use App\DTO\Cart\AddCartItemData;
use App\DTO\Cart\CartItemViewData;
use App\DTO\Cart\CartViewData;
use App\DTO\Cart\UpdateCartItemData;
use App\Models\Cart;
use App\Models\CartItem;
use App\Repositories\Cart\CartItemRepository;
use App\Repositories\Cart\CartRepository;
use App\Repositories\ProductVariantRepository;
use Illuminate\Support\Facades\Storage;

class CartService
{
    public function __construct(
        private readonly CartRepository $cartRepository,
        private readonly CartItemRepository $cartItemRepository,
        private readonly ProductVariantRepository $productVariantRepository,
    ) {}

    public function addItem(int $userId, AddCartItemData $data): Cart
    {
        $variant = $this->productVariantRepository
            ->find($data->productVariantId);

        if ($data->quantity > $variant->stock) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'quantity' => "Доступно только {$variant->stock} шт.",
            ]);
        }

        $cart = $this->cartRepository
            ->findByUserId($userId);

        if (! $cart) {
            $cart = $this->cartRepository
                ->create($userId);
        }

        $cartItem = $this->cartItemRepository
            ->findByCartAndVariant(
                $cart->id,
                $data->productVariantId,
            );

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $data->quantity;

            if ($newQuantity > $variant->stock) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'quantity' => "В наличии только {$variant->stock} шт. Вы уже добавили {$cartItem->quantity} шт.",
                ]);
            }

            $this->cartItemRepository->updateQuantity(
                $cartItem,
                $newQuantity,
            );

            return $cart;
        }

        $this->cartItemRepository->create(
            $cart->id,
            $data->productVariantId,
            $data->quantity,
        );

        return $cart;
    }

    public function getCart(int $userId): ?Cart
    {
        $cart = $this->cartRepository
            ->findByUserId($userId);

        if (! $cart) {
            return null;
        }

        return $this->cartRepository
            ->findWithItems($cart->id);
    }

    public function getCartViewData(int $userId): ?CartViewData
    {
        $cart = $this->getCart($userId);

        if (! $cart) {
            return null;
        }

        $items = [];
        $cartQuantity = 0;
        $cartTotal = 0;

        $locale = app()->getLocale();
        $fallbackLocale = config('app.fallback_locale');

        foreach ($cart->items as $cartItem) {
            $variant = $cartItem->productVariant;
            $product = $variant->product;
            $color = $variant->productColor;
            $size = $variant->productSize;

            $translation = $product->translations
                ->firstWhere('locale', $locale)
                ?? $product->translations
                    ->firstWhere('locale', $fallbackLocale);

            $categoryTranslation = $product->category?->translations
                ->firstWhere('locale', $locale)
                ?? $product->category?->translations
                    ->firstWhere('locale', $fallbackLocale);

            $colorTranslation = $color?->translations
                ->firstWhere('locale', $locale)
                ?? $color?->translations
                    ->firstWhere('locale', $fallbackLocale);

            $price = $product->prices
                ->where('is_active', true)
                ->filter(function ($productPrice) use ($cartItem) {
                    return $cartItem->quantity >= $productPrice->min_quantity
                        && (
                            $productPrice->max_quantity === null
                            || $cartItem->quantity <= $productPrice->max_quantity
                        );
                })
                ->sortByDesc('min_quantity')
                ->first();

            $unitPrice = $price
                ? ($price->sale_price ?: $price->price)
                : 0;

            $itemTotal = $unitPrice * $cartItem->quantity;

            $image = $product->media
                ->where('is_main', true)
                ->first();

            if (! $image) {
                $image = $product->media->first();
            }

            $items[] = new CartItemViewData(
                id: $cartItem->id,
                productVariantId: $cartItem->product_variant_id,
                productUrl: route(
                    'products.show',
                    $product->slug,
                ),
                imageUrl: $image
                    ? Storage::url($image->path)
                    : null,
                productName: $translation?->name
                    ?? $product->slug,
                categoryName: $categoryTranslation?->name,
                colorName: $colorTranslation?->name,
                sizeName: $size?->name,
                quantity: $cartItem->quantity,
                stock: $variant->stock,
                unitPriceFormatted: $this->formatPrice($unitPrice),
                itemTotalFormatted: $this->formatPrice($itemTotal),
                canIncrement: $cartItem->quantity < $variant->stock,
                canDecrement: $cartItem->quantity > 1,
            );

            $cartQuantity += $cartItem->quantity;
            $cartTotal += $itemTotal;
        }

        return new CartViewData(
            items: $items,
            quantity: $cartQuantity,
            totalFormatted: $this->formatPrice($cartTotal),
            quantityLabel: trans_choice(
                'товар|товара|товаров',
                $cartQuantity,
            ),
        );
    }

    public function updateQuantity(int $userId, CartItem $cartItem, UpdateCartItemData $data): CartItem
    {
        $cartItem->loadMissing([
            'cart',
            'productVariant',
        ]);

        if ($cartItem->cart->user_id !== $userId) {
            abort(403);
        }

        $stock = $cartItem->productVariant->stock;

        if ($data->quantity > $stock) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'quantity' => "Доступно только {$stock} шт.",
            ]);
        }

        return $this->cartItemRepository
            ->updateQuantity(
                $cartItem,
                $data->quantity,
            );
    }

    public function removeItem(int $userId, CartItem $cartItem): void
    {
        $cartItem->loadMissing('cart');

        if ($cartItem->cart->user_id !== $userId) {
            abort(403);
        }

        $this->cartItemRepository->delete($cartItem);
    }

    private function formatPrice(int|float $price): string
    {
        return number_format(
            $price,
            0,
            '.',
            ' ',
        );
    }

    public function getQuantity(int $userId): int
    {
        return $this->cartRepository
            ->getQuantityByUserId($userId);
    }
}
