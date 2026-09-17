<?php

namespace Tests\Feature;

use App\DTO\Order\CreateOrderData;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\ProductSize;
use App\Models\ProductVariant;
use App\Models\User;
use App\Services\Order\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_can_be_created(): void
    {
        $user = User::factory()->create();

        $product = Product::factory()->create();

        $variant = ProductVariant::factory()->create([
            'product_id' => $product->id,
            'stock' => 10,
        ]);

        ProductPrice::factory()->create([
            'product_id' => $product->id,
            'min_quantity' => 1,
            'max_quantity' => 10,
            'price' => 200000,
            'sale_price' => null,
            'is_active' => true,
        ]);

        $cart = Cart::factory()
            ->for($user)
            ->create();

        CartItem::factory()
            ->for($cart)
            ->for($variant, 'productVariant')
            ->create([
                'quantity' => 2,
            ]);

        $order = app(OrderService::class)->create(
            new CreateOrderData(
                userId: $user->id,
                customerName: $user->name,
                customerPhone: '+998901234567',
                customerEmail: $user->email,
                deliveryMethod: 'courier',
                deliveryAddress: 'Ташкент, ул. Навои, 10',
                paymentMethod: 'cash',
                comment: 'Тестовый заказ',
            )
        );

        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseCount('order_items', 1);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'user_id' => $user->id,
            'status' => 'pending',
            'customer_name' => $user->name,
            'customer_phone' => '+998901234567',
            'delivery_method' => 'courier',
            'payment_method' => 'cash',
            'payment_status' => 'pending',
            'subtotal' => 400000,
            'delivery_price' => 0,
            'total' => 400000,
            'comment' => 'Тестовый заказ',
        ]);

        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'quantity' => 2,
            'price' => 200000,
            'total' => 400000,
        ]);

        $this->assertStringStartsWith(
            'AQ-',
            $order->order_number
        );
    }

    public function test_order_cannot_be_created_when_stock_is_insufficient(): void
    {
        $user = User::factory()->create();

        $product = Product::factory()->create();

        $variant = ProductVariant::factory()->create([
            'product_id' => $product->id,
            'stock' => 1,
        ]);

        ProductPrice::factory()->create([
            'product_id' => $product->id,
            'min_quantity' => 1,
            'max_quantity' => 10,
            'price' => 200000,
            'sale_price' => null,
            'is_active' => true,
        ]);

        $cart = Cart::factory()
            ->for($user)
            ->create();

        CartItem::factory()
            ->for($cart)
            ->for($variant, 'productVariant')
            ->create([
                'quantity' => 2,
            ]);

        $this->expectException(
            \Illuminate\Validation\ValidationException::class
        );

        app(OrderService::class)->create(
            new CreateOrderData(
                userId: $user->id,
                customerName: $user->name,
                customerPhone: '+998901234567',
                customerEmail: $user->email,
                deliveryMethod: 'courier',
                deliveryAddress: 'Ташкент, ул. Навои, 10',
                paymentMethod: 'cash',
                comment: 'Тестовый заказ',
            )
        );

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_order_cannot_be_created_when_cart_is_empty(): void
    {
        $user = User::factory()->create();

        $this->expectException(
            \Illuminate\Validation\ValidationException::class
        );

        app(OrderService::class)->create(
            new CreateOrderData(
                userId: $user->id,
                customerName: $user->name,
                customerPhone: '+998901234567',
                customerEmail: $user->email,
                deliveryMethod: 'courier',
                deliveryAddress: 'Ташкент, ул. Навои, 10',
                paymentMethod: 'cash',
                comment: 'Тестовый заказ',
            )
        );
    }

    public function test_order_uses_sale_price_when_sale_price_is_available(): void
    {
        $user = User::factory()->create();

        $product = Product::factory()->create();

        $variant = ProductVariant::factory()->create([
            'product_id' => $product->id,
            'stock' => 10,
        ]);

        ProductPrice::factory()->create([
            'product_id' => $product->id,
            'min_quantity' => 1,
            'max_quantity' => 10,
            'price' => 200000,
            'sale_price' => 170000,
            'is_active' => true,
        ]);

        $cart = Cart::factory()
            ->for($user)
            ->create();

        CartItem::factory()
            ->for($cart)
            ->for($variant, 'productVariant')
            ->create([
                'quantity' => 2,
            ]);

        $order = app(OrderService::class)->create(
            new CreateOrderData(
                userId: $user->id,
                customerName: $user->name,
                customerPhone: '+998901234567',
                customerEmail: $user->email,
                deliveryMethod: 'courier',
                deliveryAddress: 'Ташкент, ул. Навои, 10',
                paymentMethod: 'cash',
                comment: 'Заказ со скидкой',
            )
        );

        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'quantity' => 2,
            'price' => 170000,
            'total' => 340000,
        ]);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'subtotal' => 340000,
            'total' => 340000,
        ]);
    }

    public function test_order_uses_bulk_price_based_on_quantity(): void
    {
        $user = User::factory()->create();

        $product = Product::factory()->create();

        $variant = ProductVariant::factory()->create([
            'product_id' => $product->id,
            'stock' => 10,
        ]);

        ProductPrice::factory()->create([
            'product_id' => $product->id,
            'min_quantity' => 1,
            'max_quantity' => 2,
            'price' => 200000,
            'sale_price' => null,
            'is_active' => true,
        ]);

        ProductPrice::factory()->create([
            'product_id' => $product->id,
            'min_quantity' => 3,
            'max_quantity' => 10,
            'price' => 180000,
            'sale_price' => null,
            'is_active' => true,
        ]);

        $cart = Cart::factory()
            ->for($user)
            ->create();

        CartItem::factory()
            ->for($cart)
            ->for($variant, 'productVariant')
            ->create([
                'quantity' => 3,
            ]);

        $order = app(OrderService::class)->create(
            new CreateOrderData(
                userId: $user->id,
                customerName: $user->name,
                customerPhone: '+998901234567',
                customerEmail: $user->email,
                deliveryMethod: 'courier',
                deliveryAddress: 'Ташкент, ул. Навои, 10',
                paymentMethod: 'cash',
                comment: 'Оптовый заказ',
            )
        );

        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'quantity' => 3,
            'price' => 180000,
            'total' => 540000,
        ]);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'subtotal' => 540000,
            'total' => 540000,
        ]);
    }

    public function test_order_can_be_created_with_multiple_items(): void
    {
        $user = User::factory()->create();

        $firstProduct = Product::factory()->create();

        $firstSize = ProductSize::factory()->create([
            'name' => '42',
        ]);

        $firstVariant = ProductVariant::factory()->create([
            'product_id' => $firstProduct->id,
            'product_size_id' => $firstSize->id,
            'stock' => 10,
        ]);

        ProductPrice::factory()->create([
            'product_id' => $firstProduct->id,
            'min_quantity' => 1,
            'max_quantity' => 10,
            'price' => 200000,
            'sale_price' => null,
            'is_active' => true,
        ]);

        $secondProduct = Product::factory()->create();

        $secondSize = ProductSize::factory()->create([
            'name' => '43',
        ]);

        $secondVariant = ProductVariant::factory()->create([
            'product_id' => $secondProduct->id,
            'product_size_id' => $secondSize->id,
            'stock' => 10,
        ]);

        ProductPrice::factory()->create([
            'product_id' => $secondProduct->id,
            'min_quantity' => 1,
            'max_quantity' => 10,
            'price' => 300000,
            'sale_price' => null,
            'is_active' => true,
        ]);

        $cart = Cart::factory()
            ->for($user)
            ->create();

        CartItem::factory()
            ->for($cart)
            ->for($firstVariant, 'productVariant')
            ->create([
                'quantity' => 2,
            ]);

        CartItem::factory()
            ->for($cart)
            ->for($secondVariant, 'productVariant')
            ->create([
                'quantity' => 1,
            ]);

        $order = app(OrderService::class)->create(
            new CreateOrderData(
                userId: $user->id,
                customerName: $user->name,
                customerPhone: '+998901234567',
                customerEmail: $user->email,
                deliveryMethod: 'courier',
                deliveryAddress: 'Ташкент, ул. Навои, 10',
                paymentMethod: 'cash',
                comment: 'Заказ с несколькими товарами',
            )
        );

        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseCount('order_items', 2);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $firstProduct->id,
            'product_variant_id' => $firstVariant->id,
            'quantity' => 2,
            'price' => 200000,
            'total' => 400000,
        ]);

        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $secondProduct->id,
            'product_variant_id' => $secondVariant->id,
            'quantity' => 1,
            'price' => 300000,
            'total' => 300000,
        ]);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'subtotal' => 700000,
            'total' => 700000,
        ]);
    }

    public function test_order_decreases_product_stock(): void
    {
        $user = User::factory()->create();

        $product = Product::factory()->create();

        $variant = ProductVariant::factory()->create([
            'product_id' => $product->id,
            'stock' => 10,
        ]);

        ProductPrice::factory()->create([
            'product_id' => $product->id,
            'min_quantity' => 1,
            'max_quantity' => 10,
            'price' => 200000,
            'sale_price' => null,
            'is_active' => true,
        ]);

        $cart = Cart::factory()
            ->for($user)
            ->create();

        CartItem::factory()
            ->for($cart)
            ->for($variant, 'productVariant')
            ->create([
                'quantity' => 2,
            ]);

        app(OrderService::class)->create(
            new CreateOrderData(
                userId: $user->id,
                customerName: $user->name,
                customerPhone: '+998901234567',
                customerEmail: $user->email,
                deliveryMethod: 'courier',
                deliveryAddress: 'Ташкент, ул. Навои, 10',
                paymentMethod: 'cash',
                comment: 'Тест списания товара',
            )
        );

        $this->assertDatabaseHas('product_variants', [
            'id' => $variant->id,
            'stock' => 8,
        ]);
    }

    public function test_order_creation_is_rolled_back_when_one_item_has_insufficient_stock(): void
    {
        $user = User::factory()->create();

        $firstProduct = Product::factory()->create();

        $firstVariant = ProductVariant::factory()->create([
            'product_id' => $firstProduct->id,
            'stock' => 10,
        ]);

        ProductPrice::factory()->create([
            'product_id' => $firstProduct->id,
            'min_quantity' => 1,
            'max_quantity' => 10,
            'price' => 200000,
            'sale_price' => null,
            'is_active' => true,
        ]);

        $secondProduct = Product::factory()->create();

        $secondVariant = ProductVariant::factory()->create([
            'product_id' => $secondProduct->id,
            'stock' => 1,
        ]);

        ProductPrice::factory()->create([
            'product_id' => $secondProduct->id,
            'min_quantity' => 1,
            'max_quantity' => 10,
            'price' => 300000,
            'sale_price' => null,
            'is_active' => true,
        ]);

        $cart = Cart::factory()
            ->for($user)
            ->create();

        CartItem::factory()
            ->for($cart)
            ->for($firstVariant, 'productVariant')
            ->create([
                'quantity' => 2,
            ]);

        CartItem::factory()
            ->for($cart)
            ->for($secondVariant, 'productVariant')
            ->create([
                'quantity' => 2,
            ]);

        try {
            app(OrderService::class)->create(
                new CreateOrderData(
                    userId: $user->id,
                    customerName: $user->name,
                    customerPhone: '+998901234567',
                    customerEmail: $user->email,
                    deliveryMethod: 'courier',
                    deliveryAddress: 'Ташкент, ул. Навои, 10',
                    paymentMethod: 'cash',
                    comment: 'Тест отката транзакции',
                )
            );

            $this->fail(
                'Ожидалось ValidationException из-за недостаточного остатка.'
            );
        } catch (\Illuminate\Validation\ValidationException) {
            // Ожидаемое исключение.
        }

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);

        $this->assertDatabaseHas('product_variants', [
            'id' => $firstVariant->id,
            'stock' => 10,
        ]);

        $this->assertDatabaseHas('product_variants', [
            'id' => $secondVariant->id,
            'stock' => 1,
        ]);
    }

    public function test_cart_is_cleared_after_order_creation(): void
    {
        $user = User::factory()->create();

        $product = Product::factory()->create();

        $variant = ProductVariant::factory()->create([
            'product_id' => $product->id,
            'stock' => 10,
        ]);

        ProductPrice::factory()->create([
            'product_id' => $product->id,
            'min_quantity' => 1,
            'max_quantity' => 10,
            'price' => 200000,
            'sale_price' => null,
            'is_active' => true,
        ]);

        $cart = Cart::factory()
            ->for($user)
            ->create();

        CartItem::factory()
            ->for($cart)
            ->for($variant, 'productVariant')
            ->create([
                'quantity' => 2,
            ]);

        $this->assertDatabaseCount('cart_items', 1);

        app(OrderService::class)->create(
            new CreateOrderData(
                userId: $user->id,
                customerName: $user->name,
                customerPhone: '+998901234567',
                customerEmail: $user->email,
                deliveryMethod: 'courier',
                deliveryAddress: 'Ташкент, ул. Навои, 10',
                paymentMethod: 'cash',
                comment: 'Тест очистки корзины',
            )
        );

        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseCount('order_items', 1);
        $this->assertDatabaseCount('cart_items', 0);
    }
}