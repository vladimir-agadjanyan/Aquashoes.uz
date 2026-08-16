<?php

namespace App\Repositories;

use App\DTO\ProductSize\CreateProductSizeData;
use App\DTO\ProductSize\UpdateProductSizeData;
use App\Models\ProductSize;

class ProductSizeRepository
{
    public function __construct(
        private readonly ProductSize $productSize
    ) {}

    public function create(CreateProductSizeData $data): ProductSize
    {
        return $this->productSize->create([
            'name' => $data->name,
            'is_active' => $data->isActive,
            'sort_order' => $data->sortOrder,
        ]);
    }

    public function update(ProductSize $productSize, UpdateProductSizeData $data): ProductSize
    {
        $productSize->update([
            'name' => $data->name,
            'is_active' => $data->isActive,
            'sort_order' => $data->sortOrder,
        ]);

        return $productSize->refresh();
    }

    public function find(int $id): ProductSize
    {
        return $this->productSize
            ->newQuery()
            ->findOrFail($id);
    }

    public function delete(ProductSize $productSize): void
    {
        $productSize->delete();
    }
}
