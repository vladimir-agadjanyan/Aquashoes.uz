<?php

namespace App\Filament\Resources\Categories\Pages;

use App\DTO\Category\CategoryTranslationData;
use App\DTO\Category\CreateCategoryData;
use App\Filament\Resources\Categories\CategoryResource;
use App\Models\Category;
use App\Services\Category\CategoryService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateCategory extends CreateRecord
{
    protected static string $resource = CategoryResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $translations = [];

        foreach ($data['translations'] as $locale => $translation) {
            $translations[] = new CategoryTranslationData(
                locale: $locale,
                name: $translation['name'],
                description: $translation['description'],
            );
        }

        $categoryData = new CreateCategoryData(
            translations: $translations,
            isActive: $data['is_active'],
            sortOrder: $data['sort_order'],
        );

        $result = app(CategoryService::class)->create($categoryData);

        return Category::findOrFail($result->id);
    }

    protected function getRedirectUrl(): string
    {
        return CategoryResource::getUrl('index');
    }
}
