<?php

namespace App\Filament\Resources\ProductSizes\Pages;

use App\DTO\ProductSize\CreateProductSizeData;
use App\Filament\Resources\ProductSizes\ProductSizeResource;
use App\Models\ProductSize;
use App\Repositories\ProductSizeRepository;
use App\Services\ProductSize\ProductSizeService;
use Filament\Resources\Pages\CreateRecord;

class CreateProductSize extends CreateRecord
{
    protected static string $resource = ProductSizeResource::class;

    protected function handleRecordCreation(array $data): ProductSize
    {
        $productSizeData = new CreateProductSizeData(
            name: $data['name'],
            isActive: $data['is_active'],
            sortOrder: $data['sort_order'],
        );

        $createdProductSize = app(ProductSizeService::class)
            ->create($productSizeData);

        return app(ProductSizeRepository::class)
            ->find($createdProductSize->id);
    }

    protected function getRedirectUrl(): string
    {
        return ProductSizeResource::getUrl('index');
    }
}
