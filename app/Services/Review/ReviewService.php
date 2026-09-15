<?php

namespace App\Services\Review;

use App\DTO\Review\CreateReviewData;
use App\DTO\Review\ProductRatingViewData;
use App\DTO\Review\ReviewViewData;
use App\Models\Review;
use App\Repositories\ReviewRepository;
use Illuminate\Database\Eloquent\Collection;

class ReviewService
{
    public function __construct(private readonly ReviewRepository $reviewRepository)
    {}

    public function create(CreateReviewData $data): Review
    {
        return $this->reviewRepository->create([
            'product_id' => $data->productId,
            'user_id' => $data->userId,
            'rating' => $data->rating,
            'text' => $data->text,
            'status' => 'pending',
        ]);
    }

    /**
     * @return ReviewViewData[]
     */
    public function getApprovedReviews(int $productId): array
    {
        $reviews = $this->reviewRepository
            ->getApprovedByProductId($productId);

        return $reviews
            ->map(
                fn (Review $review) => new ReviewViewData(
                    id: $review->id,
                    userName: $review->user->name,
                    rating: $review->rating,
                    text: $review->text,
                    createdAt: $review->created_at,
                )
            )
            ->all();
    }

    public function getRating(int $productId): ProductRatingViewData
    {
        $average = $this->reviewRepository
            ->getAverageRating($productId);

        $count = $this->reviewRepository
            ->getReviewsCount($productId);

        $distribution = $this->reviewRepository
            ->getRatingDistribution($productId);

        $distribution = collect(range(5, 1))
            ->mapWithKeys(function (int $rating) use ($distribution, $count): array {
                $ratingCount = $distribution[$rating] ?? 0;

                return [
                    $rating => [
                        'count' => $ratingCount,
                        'percent' => $count > 0
                            ? (int) round(($ratingCount / $count) * 100)
                            : 0,
                    ],
                ];
            })
            ->all();

        return new ProductRatingViewData(
            average: $average,
            count: $count,
            rounded: (int) round($average),
            distribution: $distribution,
        );
    }
}
