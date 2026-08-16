<?php

namespace App\Repositories;

use App\DTO\Product\CreateProductData;
use App\DTO\Product\UpdateProductData;
use App\Models\Product;

class ProductRepository
{
    public function __construct(private readonly Product $product) {}

    public function create(CreateProductData $data): Product
    {
        return $this->product->create([
            'category_id' => $data->categoryId,
            'slug' => $data->slug,
            'is_active' => $data->isActive,
            'sort_order' => $data->sortOrder,
        ]);
    }

    public function update(Product $product, UpdateProductData $data): Product
    {
        $product->update([
            'category_id' => $data->categoryId,
            'slug' => $data->slug,
            'is_active' => $data->isActive,
            'sort_order' => $data->sortOrder,
        ]);

        return $product->refresh();
    }

    public function find(int $id): Product
    {
        return $this->product
            ->newQuery()
            ->findOrFail($id);
    }

    public function delete(Product $product): void
    {
        $product->delete();
    }
}
