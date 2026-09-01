<?php

namespace App\DTO\Product;

use App\DTO\ProductPrice\CreateProductPriceData;

final readonly class CreateProductData
{
    /**
     * @param  ProductTranslationData[]  $translations
     * @param  ProductVariantData[]  $variants
     * @param  ProductMediaData[]  $media
     * @param  CreateProductPriceData[]  $prices
     */
    public function __construct(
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
