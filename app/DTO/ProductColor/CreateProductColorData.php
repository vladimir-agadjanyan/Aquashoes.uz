<?php

namespace App\DTO\ProductColor;

final readonly class CreateProductColorData
{
    /**
     * @param  ProductColorTranslationData[]  $translations
     */
    public function __construct(
        public array $translations,
        public bool $isActive,
        public int $sortOrder,
        public ?string $slug = null,
    ) {}
}
