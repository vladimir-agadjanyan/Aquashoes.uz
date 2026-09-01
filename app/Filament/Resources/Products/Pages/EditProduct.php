<?php

namespace App\Filament\Resources\Products\Pages;

use App\DTO\Product\ProductMediaData;
use App\DTO\Product\ProductTranslationData;
use App\DTO\Product\ProductVariantData;
use App\DTO\Product\UpdateProductData;
use App\DTO\ProductPrice\UpdateProductPriceData;
use App\Filament\Resources\Products\ProductResource;
use App\Models\Product;
use App\Models\ProductTranslation;
use App\Models\ProductVariant;
use App\Services\Product\ProductService;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['slug'] = $this->record->slug;

        $translations = ProductTranslation::query()
            ->where('product_id', $this->record->id)
            ->get()
            ->keyBy('locale');

        $data['translations'] = [
            'ru' => [
                'name' => $translations['ru']->name,
                'short_description' => $translations['ru']->short_description,
                'description' => $translations['ru']->description,
                'characteristics' => $translations['ru']->characteristics,
            ],
            'uz' => [
                'name' => $translations['uz']->name,
                'short_description' => $translations['uz']->short_description,
                'description' => $translations['uz']->description,
                'characteristics' => $translations['uz']->characteristics,
            ],
            'en' => [
                'name' => $translations['en']->name,
                'short_description' => $translations['en']->short_description,
                'description' => $translations['en']->description,
                'characteristics' => $translations['en']->characteristics,
            ],
        ];

        $data['images'] = $this->record
            ->media()
            ->where('type', 'image')
            ->orderBy('sort_order')
            ->pluck('path')
            ->values()
            ->all();

        $data['videos'] = $this->record
            ->media()
            ->where('type', 'video')
            ->orderBy('sort_order')
            ->pluck('path')
            ->values()
            ->all();

        $data['variants'] = ProductVariant::query()
            ->where('product_id', $this->record->id)
            ->orderBy('sort_order')
            ->get()
            ->map(fn (ProductVariant $variant) => [
                'id' => $variant->id,
                'product_color_id' => $variant->product_color_id,
                'product_size_id' => $variant->product_size_id,
                'sku' => $variant->sku,
                'stock' => $variant->stock,
                'is_active' => $variant->is_active,
            ])
            ->values()
            ->all();

        $data['prices'] = $this->record
            ->prices()
            ->orderBy('sort_order')
            ->get()
            ->map(fn ($price) => [
                'id' => $price->id,
                'min_quantity' => $price->min_quantity,
                'max_quantity' => $price->max_quantity,
                'price' => $price->price,
                'sale_price' => $price->sale_price,
                'is_active' => $price->is_active,
            ])
            ->values()
            ->all();

        return $data;
    }

    protected function handleRecordUpdate(
        Model $record,
        array $data
    ): Model {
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
                id: isset($variant['id'])
                    ? (int) $variant['id']
                    : null,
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
            $existingMedia = $record
                ->media()
                ->where('path', $path)
                ->where('type', 'image')
                ->first();

            $media[] = new ProductMediaData(
                id: $existingMedia?->id,
                productId: $record->id,
                type: 'image',
                path: $path,
                sortOrder: $sortOrder,
                isMain: $sortOrder === 0,
            );
        }

        $imageCount = count($data['images'] ?? []);

        foreach ($data['videos'] ?? [] as $sortOrder => $path) {
            $existingMedia = $record
                ->media()
                ->where('path', $path)
                ->where('type', 'video')
                ->first();

            $media[] = new ProductMediaData(
                id: $existingMedia?->id,
                productId: $record->id,
                type: 'video',
                path: $path,
                sortOrder: $imageCount + $sortOrder,
                isMain: false,
            );
        }

        $prices = [];

        foreach ($data['prices'] ?? [] as $sortOrder => $price) {
            $prices[] = new UpdateProductPriceData(
                id: isset($price['id'])
                    ? (int) $price['id']
                    : 0,
                productId: $record->id,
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

        $productData = new UpdateProductData(
            id: $record->id,
            categoryId: (int) $data['category_id'],
            translations: $translations,
            variants: $variants,
            media: $media,
            prices: $prices,
            isActive: $record->is_active,
            sortOrder: $record->sort_order,
            slug: $record->slug,
        );

        $result = app(ProductService::class)->update($productData);

        return Product::findOrFail($result->id);
    }

    protected function getRedirectUrl(): string
    {
        return ProductResource::getUrl('index');
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
