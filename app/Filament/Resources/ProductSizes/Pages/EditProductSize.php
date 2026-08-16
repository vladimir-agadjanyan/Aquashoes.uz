<?php

namespace App\Filament\Resources\ProductSizes\Pages;

use App\DTO\ProductSize\UpdateProductSizeData;
use App\Filament\Resources\ProductSizes\ProductSizeResource;
use App\Models\ProductSize;
use App\Services\ProductSize\ProductSizeService;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditProductSize extends EditRecord
{
    protected static string $resource = ProductSizeResource::class;

    protected function handleRecordUpdate(
        Model $record,
        array $data
    ): Model {
        $productSizeData = new UpdateProductSizeData(
            id: $record->id,
            name: $data['name'],
            isActive: $data['is_active'],
            sortOrder: $data['sort_order'],
        );

        $result = app(ProductSizeService::class)
            ->update($productSizeData);

        return ProductSize::findOrFail($result->id);
    }

    protected function getRedirectUrl(): string
    {
        return ProductSizeResource::getUrl('index');
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
