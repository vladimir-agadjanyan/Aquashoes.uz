<?php

namespace App\Repositories;

use App\DTO\ProductColor\ProductColorTranslationData;
use App\Models\ProductColorTranslation;

class ProductColorTranslationRepository
{
    public function __construct(
        private readonly ProductColorTranslation $productColorTranslation
    ) {}

    public function create(int $productColorId, ProductColorTranslationData $data): ProductColorTranslation
    {
        return $this->productColorTranslation->create([
            'product_color_id' => $productColorId,
            'locale' => $data->locale,
            'name' => $data->name,
        ]);
    }

    public function update(ProductColorTranslation $productColorTranslation, ProductColorTranslationData $data): ProductColorTranslation
    {
        $productColorTranslation->update([
            'locale' => $data->locale,
            'name' => $data->name,
        ]);

        return $productColorTranslation->refresh();
    }

    public function findByProductColorAndLocale(int $productColorId, string $locale): ProductColorTranslation
    {
        return $this->productColorTranslation
            ->newQuery()
            ->where('product_color_id', $productColorId)
            ->where('locale', $locale)
            ->firstOrFail();
    }
}
