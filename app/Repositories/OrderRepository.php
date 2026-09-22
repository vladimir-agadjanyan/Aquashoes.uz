<?php

namespace App\Repositories;

use App\Models\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class OrderRepository
{
    public function __construct(
        private readonly Order $order
    ) {}

    public function create(array $data): Order
    {
        return $this->order->create($data);
    }

    public function find(int $id): Order
    {
        return $this->order
            ->newQuery()
            ->findOrFail($id);
    }

    public function findByOrderNumber(string $orderNumber): Order
    {
        return $this->order
            ->newQuery()
            ->where('order_number', $orderNumber)
            ->firstOrFail();
    }

    public function existsByOrderNumber(string $orderNumber): bool
    {
        return $this->order
            ->newQuery()
            ->where('order_number', $orderNumber)
            ->exists();
    }

    public function getByUserId(int $userId, int $perPage = 10): LengthAwarePaginator
    {
        return $this->order
            ->newQuery()
            ->where('user_id', $userId)
            ->latest()
            ->paginate($perPage);
    }

    public function countByUserId(int $userId): int
    {
        return $this->order
            ->newQuery()
            ->where('user_id', $userId)
            ->count();
    }

    public function findByUserIdAndOrderNumber(int $userId, string $orderNumber): Order
    {
        return $this->order
            ->newQuery()
            ->where('user_id', $userId)
            ->where('order_number', $orderNumber)
            ->with([
                'items.product.media',
            ])
            ->firstOrFail();
    }
}
