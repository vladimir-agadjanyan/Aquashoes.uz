<?php

namespace App\Services\Order;

use App\DTO\Order\CreateOrderData;
use App\DTO\Order\CreateOrderItemData;
use App\DTO\Order\OrderItemViewData;
use App\DTO\Order\OrderViewData;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Repositories\Cart\CartItemRepository;
use App\Repositories\Cart\CartRepository;
use App\Repositories\OrderItemRepository;
use App\Repositories\OrderRepository;
use App\Repositories\ProductVariantRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(
        private readonly CartRepository $cartRepository,
        private readonly CartItemRepository $cartItemRepository,
        private readonly OrderRepository $orderRepository,
        private readonly OrderItemRepository $orderItemRepository,
        private readonly ProductVariantRepository $productVariantRepository,
    ) {}

    public function create(CreateOrderData $data): Order
    {
        $cart = $this->cartRepository
            ->findByUserId($data->userId);

        if (! $cart) {
            throw ValidationException::withMessages([
                'cart' => 'Корзина пуста.',
            ]);
        }

        $cart = $this->cartRepository
            ->findWithItems($cart->id);

        if (! $cart || $cart->items->isEmpty()) {
            throw ValidationException::withMessages([
                'cart' => 'Корзина пуста.',
            ]);
        }

        return DB::transaction(function () use ($data, $cart) {
            $subtotal = 0;

            $order = $this->orderRepository->create([
                'user_id' => $data->userId,
                'order_number' => $this->generateOrderNumber(),
                'status' => OrderStatus::PENDING,
                'customer_name' => $data->customerName,
                'customer_phone' => $data->customerPhone,
                'customer_email' => $data->customerEmail,
                'delivery_method' => $data->deliveryMethod,
                'delivery_address' => $data->deliveryAddress,
                'payment_method' => $data->paymentMethod,
                'payment_status' => PaymentStatus::PENDING,
                'subtotal' => 0,
                'delivery_price' => 0,
                'total' => 0,
                'comment' => $data->comment,
            ]);

            foreach ($cart->items as $cartItem) {
                $variant = $cartItem->productVariant;
                $product = $variant->product;
                $color = $variant->productColor;
                $size = $variant->productSize;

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

                if (! $price) {
                    throw ValidationException::withMessages([
                        'cart' => "Для товара «{$product->id}» не найдена актуальная цена.",
                    ]);
                }

                if ($cartItem->quantity > $variant->stock) {
                    throw ValidationException::withMessages([
                        'cart' => "Товара «{$product->id}» недостаточно на складе.",
                    ]);
                }

                $this->productVariantRepository->decreaseStock(
                    $variant->id,
                    $cartItem->quantity,
                );

                $unitPrice = $price->sale_price ?: $price->price;
                $itemTotal = $unitPrice * $cartItem->quantity;

                $translation = $product->translations
                    ->firstWhere('locale', 'ru')
                    ?? $product->translations->first();

                $colorTranslation = $color?->translations
                    ->firstWhere('locale', 'ru')
                    ?? $color?->translations->first();

                $itemData = new CreateOrderItemData(
                    productId: $product->id,
                    productVariantId: $variant->id,
                    productName: $translation?->name ?? $product->slug,
                    colorName: $colorTranslation?->name,
                    sizeName: $size?->name,
                    sku: $variant->sku,
                    quantity: $cartItem->quantity,
                    price: (float) $unitPrice,
                    total: (float) $itemTotal,
                );

                $this->orderItemRepository->create([
                    'order_id' => $order->id,
                    'product_id' => $itemData->productId,
                    'product_variant_id' => $itemData->productVariantId,
                    'product_name' => $itemData->productName,
                    'color_name' => $itemData->colorName,
                    'size_name' => $itemData->sizeName,
                    'sku' => $itemData->sku,
                    'quantity' => $itemData->quantity,
                    'price' => $itemData->price,
                    'total' => $itemData->total,
                ]);

                $subtotal += $itemTotal;
            }

            $deliveryPrice = 0;
            $total = $subtotal + $deliveryPrice;

            $order->update([
                'subtotal' => $subtotal,
                'delivery_price' => $deliveryPrice,
                'total' => $total,
            ]);

            $this->cartItemRepository->deleteByCartId($cart->id);

            return $order->load('items');
        });
    }

    public function getUserOrders(int $userId, int $perPage = 10): LengthAwarePaginator
    {
        return $this->orderRepository
            ->getByUserId(
                $userId,
                $perPage,
            );
    }

    public function getUserOrdersCount(int $userId): int
    {
        return $this->orderRepository
            ->countByUserId($userId);
    }

    public function getUserOrder(int $userId, string $orderNumber): OrderViewData
    {
        $order = $this->orderRepository
            ->findByUserIdAndOrderNumber(
                $userId,
                $orderNumber,
            );

        $items = $order->items
            ->map(function ($item) {
                $media = $item->product?->media
                    ->where('type', 'image')
                    ->sortBy('sort_order');

                $mainMedia = $media
                    ->firstWhere('is_main', true)
                    ?? $media->first();

                return new OrderItemViewData(
                    productName: $item->product_name,
                    image: $mainMedia?->path,
                    colorName: $item->color_name,
                    sizeName: $item->size_name,
                    sku: $item->sku,
                    quantity: $item->quantity,
                    price: (float) $item->price,
                    total: (float) $item->total,
                );
            })
            ->values();

        return new OrderViewData(
            order: $order,
            items: $items,
        );
    }

    public function updateStatus(Order $order, OrderStatus $status): Order
    {
        if (! $this->canChangeStatus($order->status, $status)) {
            throw ValidationException::withMessages([
                'status' => sprintf(
                    'Нельзя изменить статус заказа с «%s» на «%s».',
                    $order->status->label(),
                    $status->label(),
                ),
            ]);
        }

        $order->update([
            'status' => $status,
        ]);

        return $order->refresh();
    }

    private function canChangeStatus(OrderStatus $currentStatus, OrderStatus $newStatus): bool
    {
        return match ($currentStatus) {
            OrderStatus::PENDING => in_array(
                $newStatus,
                [
                    OrderStatus::CONFIRMED,
                    OrderStatus::CANCELLED,
                ],
                true,
            ),

            OrderStatus::CONFIRMED => in_array(
                $newStatus,
                [
                    OrderStatus::PROCESSING,
                    OrderStatus::CANCELLED,
                ],
                true,
            ),

            OrderStatus::PROCESSING => in_array(
                $newStatus,
                [
                    OrderStatus::SHIPPED,
                    OrderStatus::CANCELLED,
                ],
                true,
            ),

            OrderStatus::SHIPPED => in_array(
                $newStatus,
                [
                    OrderStatus::DELIVERED,
                    OrderStatus::CANCELLED,
                ],
                true,
            ),

            OrderStatus::DELIVERED,
            OrderStatus::CANCELLED => false,
        };
    }

    private function generateOrderNumber(): string
    {
        do {
            $orderNumber = 'AQ-'.now()->format('Ymd').'-'.random_int(1000, 9999);
        } while (
            $this->orderRepository->existsByOrderNumber($orderNumber)
        );

        return $orderNumber;
    }

    public function findByOrderNumber(string $orderNumber): Order
    {
        return $this->orderRepository
            ->findByOrderNumber($orderNumber);
    }
}
