<?php

namespace App\Repositories;

use App\DTO\Category\CreateCategoryData;
use App\DTO\Category\UpdateCategoryData;
use App\Models\Category;

class CategoryRepository
{
    public function __construct(private readonly Category $category)
    {}

    public function create(CreateCategoryData $data): Category
    {
        return $this->category->create([
            'slug' => $data->slug,
            'is_active' => $data->isActive,
            'sort_order' => $data->sortOrder,
        ]);
    }

    public function update(Category $category, UpdateCategoryData $data): Category
    {
        $category->update([
            'slug' => $data->slug,
            'is_active' => $data->isActive,
            'sort_order' => $data->sortOrder,
        ]);

        return $category->refresh();
    }

    public function find(int $id): Category
    {
        return $this->category
            ->newQuery()
            ->findOrFail($id);
    }

    public function delete(Category $category): void
    {
        $category->delete();
    }
}