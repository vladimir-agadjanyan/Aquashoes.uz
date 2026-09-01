<?php

namespace App\Repositories;

use App\DTO\Product\ProductTranslationData;
use App\Models\ProductTranslation;

class ProductTranslationRepository
{
    public function __construct(private readonly ProductTranslation $productTranslation) {}

    public function create(int $productId, ProductTranslationData $data): ProductTranslation
    {
        return $this->productTranslation->create([
            'product_id' => $productId,
            'locale' => $data->locale,
            'name' => $data->name,
            'short_description' => $data->shortDescription,
            'description' => $data->description,
            'characteristics' => $data->characteristics,
        ]);
    }

    public function update(ProductTranslation $productTranslation, ProductTranslationData $data): ProductTranslation
    {
        $productTranslation->update([
            'locale' => $data->locale,
            'name' => $data->name,
            'short_description' => $data->shortDescription,
            'description' => $data->description,
            'characteristics' => $data->characteristics,
        ]);

        return $productTranslation->refresh();
    }

    public function findByProductAndLocale(int $productId, string $locale): ProductTranslation
    {
        return $this->productTranslation
            ->newQuery()
            ->where('product_id', $productId)
            ->where('locale', $locale)
            ->firstOrFail();
    }
}
