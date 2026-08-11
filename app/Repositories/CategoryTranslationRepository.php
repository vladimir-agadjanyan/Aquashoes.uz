<?php

namespace App\Repositories;

use App\DTO\Category\CreateCategoryData;
use App\Models\CategoryTranslation;

class CategoryTranslationRepository
{
    public function __construct(private readonly CategoryTranslation $categoryTranslation)
    {}

    public function create(int $categoryId, CreateCategoryData $data): CategoryTranslation
    {
        return $this->categoryTranslation->create([
            'category_id' => $categoryId,
            'locale' => $data->locale,
            'name' => $data->name,
            'description' => $data->description,
        ]);
    }
}