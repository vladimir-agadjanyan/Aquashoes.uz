<?php

namespace App\Filament\Resources\ProductColors\Pages;

use App\DTO\ProductColor\ProductColorTranslationData;
use App\DTO\ProductColor\UpdateProductColorData;
use App\Filament\Resources\ProductColors\ProductColorResource;
use App\Models\ProductColor;
use App\Models\ProductColorTranslation;
use App\Services\ProductColor\ProductColorService;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditProductColor extends EditRecord
{
    protected static string $resource = ProductColorResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $translations = ProductColorTranslation::query()
            ->where('product_color_id', $this->record->id)
            ->get()
            ->keyBy('locale');

        $data['translations'] = [
            'ru' => [
                'name' => $translations['ru']->name,
            ],
            'uz' => [
                'name' => $translations['uz']->name,
            ],
            'en' => [
                'name' => $translations['en']->name,
            ],
        ];

        return $data;
    }

    protected function handleRecordUpdate(
        Model $record,
        array $data
    ): Model {
        $translations = [];

        foreach ($data['translations'] as $locale => $translation) {
            $translations[] = new ProductColorTranslationData(
                locale: $locale,
                name: $translation['name'],
            );
        }

        $productColorData = new UpdateProductColorData(
            id: $record->id,
            translations: $translations,
            isActive: $data['is_active'],
            sortOrder: $data['sort_order'],
        );

        $result = app(ProductColorService::class)
            ->update($productColorData);

        return ProductColor::findOrFail($result->id);
    }

    protected function getRedirectUrl(): string
    {
        return ProductColorResource::getUrl('index');
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
