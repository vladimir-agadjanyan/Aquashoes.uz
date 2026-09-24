<?php

namespace App\Repositories;

use App\Models\Review;
use Illuminate\Database\Eloquent\Collection;

class ReviewRepository
{
    public function __construct(
        private readonly Review $review
    ) {}

    public function create(array $data): Review
    {
        return $this->review->create($data);
    }

    public function getApprovedByProductId(int $productId): Collection
    {
        return $this->review
            ->newQuery()
            ->where('product_id', $productId)
            ->where('status', 'approved')
            ->with('user')
            ->latest()
            ->get();
    }

    public function getAverageRating(int $productId): float
    {
        return (float) $this->review
            ->newQuery()
            ->where('product_id', $productId)
            ->where('status', 'approved')
            ->avg('rating');
    }

    public function getReviewsCount(int $productId): int
    {
        return $this->review
            ->newQuery()
            ->where('product_id', $productId)
            ->where('status', 'approved')
            ->count();
    }

    public function getRatingDistribution(int $productId): array
    {
        return $this->review
            ->newQuery()
            ->where('product_id', $productId)
            ->where('status', 'approved')
            ->selectRaw('rating, COUNT(*) as count')
            ->groupBy('rating')
            ->pluck('count', 'rating')
            ->map(fn ($count) => (int) $count)
            ->all();
    }
}
