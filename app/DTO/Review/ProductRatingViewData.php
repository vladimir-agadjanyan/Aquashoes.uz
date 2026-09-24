<?php

namespace App\DTO\Review;

final readonly class ProductRatingViewData
{
    public function __construct(
        public float $average,
        public int $count,
        public int $rounded,
        public array $distribution = []
    ) {}
}
