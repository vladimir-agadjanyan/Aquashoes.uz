<?php

namespace App\DTO\Category;

final readonly class CreateCategoryData
{
    /**
     * @param  CategoryTranslationData[]  $translations
     */
    public function __construct(
        public array $translations,
        public int $sortOrder,
        public ?string $slug = null,

    ) {}
}
