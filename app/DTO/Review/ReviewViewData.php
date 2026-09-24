<?php

namespace App\DTO\Review;

use Carbon\Carbon;

final readonly class ReviewViewData
{
    public function __construct(
        public int $id,
        public string $userName,
        public int $rating,
        public string $text,
        public Carbon $createdAt,
    ) {}
}
