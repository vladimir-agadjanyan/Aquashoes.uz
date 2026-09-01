<?php

namespace App\Repositories;

use App\DTO\Product\CreateProductData;
use App\DTO\Product\UpdateProductData;
use App\Models\Product;

class ProductRepository
{
    public function __construct(
        private readonly Product $product
    ) {}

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

    public function getRecommendations(
        int $productId,
        int $categoryId,
        int $limit = 4,
    ) {
        $recommendations = $this->product
            ->newQuery()
            ->where('is_active', true)
            ->where('category_id', $categoryId)
            ->where('id', '!=', $productId)
            ->with([
                'translations',
                'media',
                'prices',
            ])
            ->orderBy('sort_order')
            ->limit($limit)
            ->get();

        $remaining = $limit - $recommendations->count();

        if ($remaining > 0) {
            $additionalRecommendations = $this->product
                ->newQuery()
                ->where('is_active', true)
                ->where('id', '!=', $productId)
                ->whereNotIn(
                    'id',
                    $recommendations->pluck('id')
                )
                ->with([
                    'translations',
                    'media',
                    'prices',
                ])
                ->orderBy('sort_order')
                ->limit($remaining)
                ->get();

            $recommendations = $recommendations
                ->concat($additionalRecommendations);
        }

        return $recommendations;
    }

    public function delete(Product $product): void
    {
        $product->delete();
    }
}
