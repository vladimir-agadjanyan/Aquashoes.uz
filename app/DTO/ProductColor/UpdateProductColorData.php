<?php

namespace App\DTO\ProductColor;

final readonly class UpdateProductColorData
{
    /**
     * @param  ProductColorTranslationData[]  $translations
     */
    public function __construct(
        public int $id,
        public array $translations,
        public bool $isActive,
        public int $sortOrder,
        public ?string $slug = null,
    ) {}
}
