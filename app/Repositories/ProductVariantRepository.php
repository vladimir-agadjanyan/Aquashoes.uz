<?php

namespace App\Repositories;

use App\DTO\Product\ProductVariantData;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;

class ProductVariantRepository
{
    public function __construct(
        private readonly ProductVariant $productVariant
    ) {}

    public function create(int $productId, ProductVariantData $data): ProductVariant
    {
        return $this->productVariant->create([
            'product_id' => $productId,
            'product_color_id' => $data->productColorId,
            'product_size_id' => $data->productSizeId,
            'sku' => $data->sku,
            'stock' => $data->stock,
            'is_active' => $data->isActive,
            'sort_order' => $data->sortOrder,
        ]);
    }

    public function update(ProductVariant $productVariant, ProductVariantData $data): ProductVariant
    {
        $productVariant->update([
            'product_color_id' => $data->productColorId,
            'product_size_id' => $data->productSizeId,
            'sku' => $data->sku,
            'stock' => $data->stock,
            'is_active' => $data->isActive,
            'sort_order' => $data->sortOrder,
        ]);

        return $productVariant->refresh();
    }

    public function find(int $id): ProductVariant
    {
        return $this->productVariant
            ->newQuery()
            ->findOrFail($id);
    }

    public function findByProductIdAndId(int $productId, int $id): ProductVariant
    {
        return $this->productVariant
            ->newQuery()
            ->where('product_id', $productId)
            ->whereKey($id)
            ->firstOrFail();
    }

    public function getByProductId(int $productId): Collection
    {
        return $this->productVariant
            ->newQuery()
            ->where('product_id', $productId)
            ->get();
    }

    public function decreaseStock(int $productVariantId, int $quantity): void
    {
        $variant = $this->productVariant
            ->newQuery()
            ->lockForUpdate()
            ->findOrFail($productVariantId);

        if ($variant->stock < $quantity) {
            throw ValidationException::withMessages([
                'cart' => 'Недостаточно товара на складе.',
            ]);
        }

        $variant->decrement('stock', $quantity);
    }

    public function delete(ProductVariant $productVariant): void
    {
        $productVariant->delete();
    }
}
