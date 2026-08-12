<?php

namespace App\Repositories;

use App\DTO\Category\CategoryTranslationData;
use App\Models\CategoryTranslation;

class CategoryTranslationRepository
{
    public function __construct(
        private readonly CategoryTranslation $categoryTranslation
    ) {}

    public function create(int $categoryId, CategoryTranslationData $data): CategoryTranslation
    {
        return $this->categoryTranslation->create([
            'category_id' => $categoryId,
            'locale' => $data->locale,
            'name' => $data->name,
            'description' => $data->description,
        ]);
    }

    public function update(CategoryTranslation $categoryTranslation, CategoryTranslationData $data): CategoryTranslation
    {
        $categoryTranslation->update([
            'locale' => $data->locale,
            'name' => $data->name,
            'description' => $data->description,
        ]);

        return $categoryTranslation->refresh();
    }

    public function findByCategoryAndLocale(int $categoryId, string $locale): CategoryTranslation
    {
        return $this->categoryTranslation
            ->newQuery()
            ->where('category_id', $categoryId)
            ->where('locale', $locale)
            ->firstOrFail();
    }
}
