<?php

namespace App\DTO\Order;

final readonly class CreateOrderData
{
    public function __construct(
        public int $userId,
        public string $customerName,
        public string $customerPhone,
        public ?string $customerEmail,
        public string $deliveryMethod,
        public ?string $deliveryAddress,
        public string $paymentMethod,
        public ?string $comment,
    ) {}
}
