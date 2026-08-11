<?php

namespace App\Repositories;

use App\DTO\Category\CreateCategoryData;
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
}