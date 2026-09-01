<?php

namespace App\DTO\Product;

use App\DTO\ProductPrice\UpdateProductPriceData;

final readonly class UpdateProductData
{
    /**
     * @param  ProductTranslationData[]  $translations
     * @param  ProductVariantData[]  $variants
     * @param  ProductMediaData[]  $media
     * @param  UpdateProductPriceData[]  $prices
     */
    public function __construct(
        public int $id,
        public int $categoryId,
        public array $translations,
        public array $variants,
        public array $media,
        public array $prices,
        public bool $isActive,
        public int $sortOrder,
        public string $slug,
    ) {}
}
