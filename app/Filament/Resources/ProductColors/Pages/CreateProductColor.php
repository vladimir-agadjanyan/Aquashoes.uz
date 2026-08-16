<?php

namespace App\Filament\Resources\ProductColors\Pages;

use App\DTO\ProductColor\CreateProductColorData;
use App\DTO\ProductColor\ProductColorTranslationData;
use App\Filament\Resources\ProductColors\ProductColorResource;
use App\Models\ProductColor;
use App\Repositories\ProductColorRepository;
use App\Services\ProductColor\ProductColorService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Str;

class CreateProductColor extends CreateRecord
{
    protected static string $resource = ProductColorResource::class;

    protected function handleRecordCreation(array $data): ProductColor
    {
        $translations = [];

        foreach ($data['translations'] as $locale => $translation) {
            $translations[] = new ProductColorTranslationData(
                locale: $locale,
                name: $translation['name'],
            );
        }

        $productColorData = new CreateProductColorData(
            translations: $translations,
            isActive: $data['is_active'],
            sortOrder: $data['sort_order'],
            slug: Str::slug($data['translations']['ru']['name']),
        );

        $createdProductColor = app(ProductColorService::class)
            ->create($productColorData);

        return app(ProductColorRepository::class)
            ->find($createdProductColor->id);
    }

    protected function getRedirectUrl(): string
    {
        return ProductColorResource::getUrl('index');
    }
}
