<?php

namespace App\DTO\Product;

final readonly class CreateProductData
{
    /**
     * @param  ProductTranslationData[]  $translations
     * @param  ProductVariantData[]  $variants
     * @param  ProductMediaData[]  $media
     * @param  \App\DTO\ProductPrice\CreateProductPriceData[]  $prices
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