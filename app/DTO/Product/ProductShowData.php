<?php

namespace App\DTO\Product;

use App\DTO\Review\ProductRatingViewData;
use App\DTO\Review\ReviewViewData;
use App\Models\CategoryTranslation;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\ProductTranslation;
use Illuminate\Support\Collection;

readonly class ProductShowData
{
    public function __construct(
        public Product $product,
        public ?ProductTranslation $translation,
        public ?CategoryTranslation $category,

        public ?ProductPrice $price,
        public Collection $prices,
        public ?int $discountPercent,

        public Collection $media,
        public Collection $images,
        public Collection $videos,
        public ?array $mainMedia,

        public Collection $variants,
        public Collection $colors,
        public ?array $selectedVariant,

        public Collection $recommendations,

        /** @var ReviewViewData[] */
        public array $reviews,

        public ProductRatingViewData $rating,
    ) {}
}
