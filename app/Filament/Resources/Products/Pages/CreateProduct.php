<?php

namespace App\Filament\Resources\Products\Pages;

use App\DTO\Product\CreateProductData;
use App\DTO\Product\ProductTranslationData;
use App\DTO\Product\ProductVariantData;
use App\Filament\Resources\Products\ProductResource;
use App\Models\Product;
use App\Repositories\ProductRepository;
use App\Services\Product\ProductService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Str;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    protected function handleRecordCreation(array $data): Product
    {
        $translations = [];

        foreach ($data['translations'] as $locale => $translation) {
            $translations[] = new ProductTranslationData(
                locale: $locale,
                name: $translation['name'],
                description: $translation['description'] ?? null,
            );
        }

        $variants = [];

        foreach ($data['variants'] ?? [] as $variant) {
            $variants[] = new ProductVariantData(
                productColorId: $variant['product_color_id'],
                productSizeId: $variant['product_size_id'],
                sku: $variant['sku'],
                stock: $variant['stock'],
                isActive: true,
                sortOrder: 0,
            );
        }

        $productData = new CreateProductData(
            categoryId: $data['category_id'],
            translations: $translations,
            variants: $variants,
            isActive: true,
            sortOrder: 0,
            slug: Str::slug($data['translations']['ru']['name']),
        );

        $createdProduct = app(ProductService::class)->create($productData);

        return app(ProductRepository::class)->find($createdProduct->id);
    }

    protected function getRedirectUrl(): string
    {
        return ProductResource::getUrl('index');
    }
}
