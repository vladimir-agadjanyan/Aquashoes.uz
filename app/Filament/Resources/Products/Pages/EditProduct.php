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
use Illuminate\Support\Str;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $translations = ProductTranslation::query()
            ->where('product_id', $this->record->id)
            ->get()
            ->keyBy('locale');

        $data['translations'] = [
            'ru' => [
                'name' => $translations['ru']->name,
                'description' => $translations['ru']->description,
            ],
            'uz' => [
                'name' => $translations['uz']->name,
                'description' => $translations['uz']->description,
            ],
            'en' => [
                'name' => $translations['en']->name,
                'description' => $translations['en']->description,
            ],
        ];

        $data['media'] = $this->record
            ->media()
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
                description: $translation['description'],
            );
        }

        $variants = [];

        foreach ($data['variants'] ?? [] as $variant) {
            $variants[] = new ProductVariantData(
                id: isset($variant['id'])
                    ? (int) $variant['id']
                    : null,
                productColorId: (int) $variant['product_color_id'],
                productSizeId: (int) $variant['product_size_id'],
                sku: $variant['sku'],
                stock: (int) $variant['stock'],
                isActive: (bool) ($variant['is_active'] ?? true),
                sortOrder: 0,
            );
        }

        $media = [];

        foreach ($data['media'] ?? [] as $sortOrder => $path) {
            $existingMedia = $record
                ->media()
                ->where('path', $path)
                ->first();

            $extension = strtolower(
                pathinfo($path, PATHINFO_EXTENSION)
            );

            $type = in_array($extension, [
                'mp4',
                'mov',
                'webm',
            ], true)
                ? 'video'
                : 'image';

            $media[] = new ProductMediaData(
                id: $existingMedia?->id,
                productId: $record->id,
                type: $type,
                path: $path,
                sortOrder: $sortOrder,
                isMain: false,
            );
        }

        $mainImageIndex = collect($media)
            ->search(
                fn (ProductMediaData $media) => $media->type === 'image'
            );

        if ($mainImageIndex !== false) {
            $media[$mainImageIndex] = new ProductMediaData(
                id: $media[$mainImageIndex]->id,
                productId: $media[$mainImageIndex]->productId,
                type: $media[$mainImageIndex]->type,
                path: $media[$mainImageIndex]->path,
                sortOrder: $media[$mainImageIndex]->sortOrder,
                isMain: true,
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
            slug: Str::slug($data['translations']['ru']['name']),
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