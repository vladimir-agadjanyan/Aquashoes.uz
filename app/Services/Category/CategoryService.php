<?php

namespace App\Services\Category;

use App\DTO\Category\CategoryData;
use App\DTO\Category\CreateCategoryData;
use App\Repositories\CategoryRepository;
use App\Repositories\CategoryTranslationRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategoryService
{
    public function __construct(
        private readonly CategoryRepository $categoryRepository,
        private readonly CategoryTranslationRepository $categoryTranslationRepository,
    ) {}

    public function create(CreateCategoryData $data): CategoryData
    {
        $data = new CreateCategoryData(
            name: $data->name,
            locale: $data->locale,
            description: $data->description,
            isActive: $data->isActive,
            sortOrder: $data->sortOrder,
            slug: Str::slug($data->name),
        );

        $category = DB::transaction(function () use ($data) {
            $category = $this->categoryRepository->create($data);

            $this->categoryTranslationRepository->create(categoryId: $category->id, data: $data);

            return $category;
        });

        return new CategoryData(
            id: $category->id,
            slug: $category->slug,
            isActive: $category->is_active,
            sortOrder: $category->sort_order,
        );
    }
}