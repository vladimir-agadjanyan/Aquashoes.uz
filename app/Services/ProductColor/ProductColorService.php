<?php

namespace App\Services\ProductColor;

use App\DTO\ProductColor\CreateProductColorData;
use App\DTO\ProductColor\ProductColorData;
use App\DTO\ProductColor\UpdateProductColorData;
use App\Repositories\ProductColorRepository;
use App\Repositories\ProductColorTranslationRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductColorService
{
    public function __construct(
        private readonly ProductColorRepository $productColorRepository,
        private readonly ProductColorTranslationRepository $productColorTranslationRepository,
    ) {}

    public function create(CreateProductColorData $data): ProductColorData
    {
        $russianTranslation = collect($data->translations)
            ->firstWhere('locale', 'ru');

        $data = new CreateProductColorData(
            translations: $data->translations,
            isActive: $data->isActive,
            sortOrder: $data->sortOrder,
            slug: $data->slug ?: Str::slug($russianTranslation->name),
        );

        $productColor = DB::transaction(function () use ($data) {
            $productColor = $this->productColorRepository->create($data);

            foreach ($data->translations as $translation) {
                $this->productColorTranslationRepository->create(
                    productColorId: $productColor->id,
                    data: $translation,
                );
            }

            return $productColor;
        });

        return new ProductColorData(
            id: $productColor->id,
            slug: $productColor->slug,
            isActive: $productColor->is_active,
            sortOrder: $productColor->sort_order,
        );
    }

    public function update(UpdateProductColorData $data): ProductColorData
    {
        $russianTranslation = collect($data->translations)
            ->firstWhere('locale', 'ru');

        $data = new UpdateProductColorData(
            id: $data->id,
            translations: $data->translations,
            isActive: $data->isActive,
            sortOrder: $data->sortOrder,
            slug: Str::slug($russianTranslation->name),
        );

        $productColor = DB::transaction(function () use ($data) {
            $productColor = $this->productColorRepository->find($data->id);

            $productColor = $this->productColorRepository->update(
                productColor: $productColor,
                data: $data,
            );

            foreach ($data->translations as $translation) {
                $productColorTranslation = $this->productColorTranslationRepository
                    ->findByProductColorAndLocale(
                        productColorId: $productColor->id,
                        locale: $translation->locale,
                    );

                $this->productColorTranslationRepository->update(
                    productColorTranslation: $productColorTranslation,
                    data: $translation,
                );
            }

            return $productColor;
        });

        return new ProductColorData(
            id: $productColor->id,
            slug: $productColor->slug,
            isActive: $productColor->is_active,
            sortOrder: $productColor->sort_order,
        );
    }

    public function find(int $id): ProductColorData
    {
        $productColor = $this->productColorRepository->find($id);

        return new ProductColorData(
            id: $productColor->id,
            slug: $productColor->slug,
            isActive: $productColor->is_active,
            sortOrder: $productColor->sort_order,
        );
    }

    public function delete(int $id): void
    {
        $productColor = $this->productColorRepository->find($id);

        $this->productColorRepository->delete($productColor);
    }
}
