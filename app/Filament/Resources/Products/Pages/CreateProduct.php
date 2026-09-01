<?php

namespace App\Filament\Resources\Products\Pages;

use App\DTO\Product\CreateProductData;
use App\DTO\Product\ProductMediaData;
use App\DTO\Product\ProductTranslationData;
use App\DTO\Product\ProductVariantData;
use App\DTO\ProductPrice\CreateProductPriceData;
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
                shortDescription: $translation['short_description'] ?? null,
                description: $translation['description'] ?? null,
                characteristics: $translation['characteristics'] ?? null,
            );
        }

        $variants = [];

        foreach ($data['variants'] ?? [] as $sortOrder => $variant) {
            $variants[] = new ProductVariantData(
                id: null,
                productColorId: (int) $variant['product_color_id'],
                productSizeId: (int) $variant['product_size_id'],
                sku: $variant['sku'],
                stock: (int) $variant['stock'],
                isActive: (bool) ($variant['is_active'] ?? true),
                sortOrder: $sortOrder,
            );
        }

        $media = [];

        foreach ($data['images'] ?? [] as $sortOrder => $path) {
            $media[] = new ProductMediaData(
                id: null,
                productId: null,
                type: 'image',
                path: $path,
                sortOrder: $sortOrder,
                isMain: $sortOrder === 0,
            );
        }

        $imageCount = count($data['images'] ?? []);

        foreach ($data['videos'] ?? [] as $sortOrder => $path) {
            $media[] = new ProductMediaData(
                id: null,
                productId: null,
                type: 'video',
                path: $path,
                sortOrder: $imageCount + $sortOrder,
                isMain: false,
            );
        }

        $prices = [];

        foreach ($data['prices'] ?? [] as $sortOrder => $price) {
            $prices[] = new CreateProductPriceData(
                productId: 0,
                minQuantity: (int) $price['min_quantity'],
                maxQuantity: isset($price['max_quantity'])
                    && $price['max_quantity'] !== ''
                    ? (int) $price['max_quantity']
                    : null,
                price: (float) $price['price'],
                salePrice: isset($price['sale_price'])
                    && $price['sale_price'] !== ''
                    ? (float) $price['sale_price']
                    : null,
                isActive: (bool) ($price['is_active'] ?? true),
                sortOrder: $sortOrder,
            );
        }

        $productData = new CreateProductData(
            categoryId: (int) $data['category_id'],
            translations: $translations,
            variants: $variants,
            media: $media,
            prices: $prices,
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
