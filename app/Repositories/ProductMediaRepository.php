<?php

namespace App\Repositories;

use App\DTO\Product\ProductMediaData;
use App\Models\ProductMedia;
use Illuminate\Database\Eloquent\Collection;

class ProductMediaRepository
{
    public function __construct(
        private readonly ProductMedia $productMedia
    ) {}

    public function create(ProductMediaData $data): ProductMedia
    {
        return $this->productMedia->create([
            'product_id' => $data->productId,
            'type' => $data->type,
            'path' => $data->path,
            'sort_order' => $data->sortOrder,
            'is_main' => $data->isMain,
        ]);
    }

    public function update(ProductMedia $productMedia, ProductMediaData $data): ProductMedia
    {
        $productMedia->update([
            'product_id' => $data->productId,
            'type' => $data->type,
            'path' => $data->path,
            'sort_order' => $data->sortOrder,
            'is_main' => $data->isMain,
        ]);

        return $productMedia->refresh();
    }

    public function find(int $id): ProductMedia
    {
        return $this->productMedia
            ->newQuery()
            ->findOrFail($id);
    }

    public function getByProductId(int $productId): Collection
    {
        return $this->productMedia
            ->newQuery()
            ->where('product_id', $productId)
            ->orderBy('sort_order')
            ->get();
    }

    public function delete(ProductMedia $productMedia): void
    {
        $productMedia->delete();
    }
}
