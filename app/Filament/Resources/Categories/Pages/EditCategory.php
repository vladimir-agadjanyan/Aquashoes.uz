<?php

namespace App\Filament\Resources\Categories\Pages;

use App\DTO\Category\CategoryTranslationData;
use App\DTO\Category\UpdateCategoryData;
use App\Filament\Resources\Categories\CategoryResource;
use App\Models\Category;
use App\Models\CategoryTranslation;
use App\Services\Category\CategoryService;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditCategory extends EditRecord
{
    protected static string $resource = CategoryResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $translations = CategoryTranslation::query()
            ->where('category_id', $this->record->id)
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

        return $data;
    }

    protected function handleRecordUpdate(
        Model $record,
        array $data
    ): Model {
        $translations = [];

        foreach ($data['translations'] as $locale => $translation) {
            $translations[] = new CategoryTranslationData(
                locale: $locale,
                name: $translation['name'],
                description: $translation['description'],
            );
        }

        $categoryData = new UpdateCategoryData(
            id: $record->id,
            translations: $translations,
            isActive: $data['is_active'],
            sortOrder: $data['sort_order'],
        );

        $result = app(CategoryService::class)->update($categoryData);

        return Category::findOrFail($result->id);
    }

    protected function getRedirectUrl(): string
    {
        return CategoryResource::getUrl('index');
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
