<?php

namespace App\DTO\Category;

final readonly class UpdateCategoryData
{
    /**
     * @param  CategoryTranslationData[]  $translations
     */
    public function __construct(
        public int $id,
        public array $translations,
        public bool $isActive,
        public int $sortOrder,
        public ?string $slug = null,
    ) {}
}
