<?php

namespace App\Repositories;

use App\DTO\ProductPrice\CreateProductPriceData;
use App\DTO\ProductPrice\UpdateProductPriceData;
use App\Models\ProductPrice;

class ProductPriceRepository
{
    public function __construct(
        private readonly ProductPrice $productPrice,
    ) {}

    public function create(CreateProductPriceData $data): ProductPrice
    {
        return $this->productPrice->create([
            'product_id' => $data->productId,
            'min_quantity' => $data->minQuantity,
            'max_quantity' => $data->maxQuantity,
            'price' => $data->price,
            'sale_price' => $data->salePrice,
            'is_active' => $data->isActive,
            'sort_order' => $data->sortOrder,
        ]);
    }

    public function update(ProductPrice $productPrice, UpdateProductPriceData $data): ProductPrice
    {
        $productPrice->update([
            'product_id' => $data->productId,
            'min_quantity' => $data->minQuantity,
            'max_quantity' => $data->maxQuantity,
            'price' => $data->price,
            'sale_price' => $data->salePrice,
            'is_active' => $data->isActive,
            'sort_order' => $data->sortOrder,
        ]);

        return $productPrice->refresh();
    }

    public function find(int $id): ProductPrice
    {
        return $this->productPrice
            ->newQuery()
            ->findOrFail($id);
    }

    public function getByProductId(int $productId)
    {
        return $this->productPrice
            ->newQuery()
            ->where('product_id', $productId)
            ->orderBy('sort_order')
            ->get();
    }

    public function delete(ProductPrice $productPrice): void
    {
        $productPrice->delete();
    }
}
