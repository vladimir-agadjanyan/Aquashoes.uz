<?php

namespace App\DTO\Review;

final readonly class CreateReviewData
{
    public function __construct(
        public int $productId,
        public int $userId,
        public int $rating,
        public string $text,
    ) {}
}
