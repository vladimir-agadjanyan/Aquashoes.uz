<?php

namespace App\Services\Category;

use App\DTO\Category\CategoryData;
use App\DTO\Category\CreateCategoryData;
use App\DTO\Category\UpdateCategoryData;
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
        $russianTranslation = collect($data->translations)
            ->firstWhere('locale', 'ru');

        $data = new CreateCategoryData(
            translations: $data->translations,
            isActive: $data->isActive,
            sortOrder: $data->sortOrder,
            slug: Str::slug($russianTranslation->name),
        );

        $category = DB::transaction(function () use ($data) {
            $category = $this->categoryRepository->create($data);

            foreach ($data->translations as $translation) {
                $this->categoryTranslationRepository->create(
                    categoryId: $category->id,
                    data: $translation,
                );
            }

            return $category;
        });

        return new CategoryData(
            id: $category->id,
            slug: $category->slug,
            isActive: $category->is_active,
            sortOrder: $category->sort_order,
        );
    }

    public function update(UpdateCategoryData $data): CategoryData
    {
        $russianTranslation = collect($data->translations)
            ->firstWhere('locale', 'ru');

        $data = new UpdateCategoryData(
            id: $data->id,
            translations: $data->translations,
            isActive: $data->isActive,
            sortOrder: $data->sortOrder,
            slug: Str::slug($russianTranslation->name),
        );

        $category = DB::transaction(function () use ($data) {
            $category = $this->categoryRepository->find($data->id);

            $category = $this->categoryRepository->update(
                category: $category,
                data: $data,
            );

            foreach ($data->translations as $translation) {
                $categoryTranslation = $this->categoryTranslationRepository
                    ->findByCategoryAndLocale(
                        categoryId: $category->id,
                        locale: $translation->locale,
                    );

                $this->categoryTranslationRepository->update(
                    categoryTranslation: $categoryTranslation,
                    data: $translation,
                );
            }

            return $category;
        });

        return new CategoryData(
            id: $category->id,
            slug: $category->slug,
            isActive: $category->is_active,
            sortOrder: $category->sort_order,
        );
    }

    public function find(int $id): CategoryData
    {
        $category = $this->categoryRepository->find($id);

        return new CategoryData(
            id: $category->id,
            slug: $category->slug,
            isActive: $category->is_active,
            sortOrder: $category->sort_order,
        );
    }

    public function delete(int $id): void
    {
        $category = $this->categoryRepository->find($id);

        $this->categoryRepository->delete($category);
    }
}
