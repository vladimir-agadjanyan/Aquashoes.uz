<?php

namespace App\Repositories;

use App\DTO\ProductColor\CreateProductColorData;
use App\DTO\ProductColor\UpdateProductColorData;
use App\Models\ProductColor;

class ProductColorRepository
{
    public function __construct(
        private readonly ProductColor $productColor
    ) {}

    public function create(CreateProductColorData $data): ProductColor
    {
        return $this->productColor->create([
            'slug' => $data->slug,
            'is_active' => $data->isActive,
            'sort_order' => $data->sortOrder,
        ]);
    }

    public function update(ProductColor $productColor, UpdateProductColorData $data): ProductColor
    {
        $productColor->update([
            'slug' => $data->slug,
            'is_active' => $data->isActive,
            'sort_order' => $data->sortOrder,
        ]);

        return $productColor->refresh();
    }

    public function find(int $id): ProductColor
    {
        return $this->productColor
            ->newQuery()
            ->findOrFail($id);
    }

    public function delete(ProductColor $productColor): void
    {
        $productColor->delete();
    }
}
