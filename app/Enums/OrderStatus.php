<?php

namespace App\Enums;

enum OrderStatus: string
{
    case PENDING = 'pending';
    case CONFIRMED = 'confirmed';
    case PROCESSING = 'processing';
    case SHIPPED = 'shipped';
    case DELIVERED = 'delivered';
    case CANCELLED = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Ожидает подтверждения',
            self::CONFIRMED => 'Подтверждён',
            self::PROCESSING => 'Собирается',
            self::SHIPPED => 'Передан в доставку',
            self::DELIVERED => 'Доставлен',
            self::CANCELLED => 'Отменён',
        };
    }
}
