<?php

namespace App\Services\Product;

use App\DTO\Product\CreateProductData;
use App\DTO\Product\ProductData;
use App\DTO\Product\UpdateProductData;
use App\Repositories\ProductRepository;
use App\Repositories\ProductTranslationRepository;
use App\Repositories\ProductVariantRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductService
{
    public function __construct(
        private readonly ProductRepository $productRepository,
        private readonly ProductTranslationRepository $productTranslationRepository,
        private readonly ProductVariantRepository $productVariantRepository,
    ) {}

    public function create(CreateProductData $data): ProductData
    {
        $russianTranslation = collect($data->translations)
            ->firstWhere('locale', 'ru');

        $data = new CreateProductData(
            categoryId: $data->categoryId,
            translations: $data->translations,
            variants: $data->variants,
            isActive: $data->isActive,
            sortOrder: $data->sortOrder,
            slug: $data->slug ?: Str::slug($russianTranslation->name),
        );

        $product = DB::transaction(function () use ($data) {
            $product = $this->productRepository->create($data);

            foreach ($data->translations as $translation) {
                $this->productTranslationRepository->create(
                    productId: $product->id,
                    data: $translation,
                );
            }

            foreach ($data->variants as $variant) {
                $this->productVariantRepository->create(
                    productId: $product->id,
                    data: $variant,
                );
            }

            return $product;
        });

        return new ProductData(
            id: $product->id,
            slug: $product->slug,
            isActive: $product->is_active,
            sortOrder: $product->sort_order,
        );
    }

    public function update(UpdateProductData $data): ProductData
    {
        $product = DB::transaction(function () use ($data) {
            $product = $this->productRepository->find($data->id);

            $product = $this->productRepository->update(
                product: $product,
                data: $data,
            );

            foreach ($data->translations as $translation) {
                $productTranslation = $this->productTranslationRepository
                    ->findByProductAndLocale(
                        productId: $product->id,
                        locale: $translation->locale,
                    );

                $this->productTranslationRepository->update(
                    productTranslation: $productTranslation,
                    data: $translation,
                );
            }

            $existingVariants = $this->productVariantRepository
                ->getByProductId($product->id);

            $existingVariantIds = $existingVariants
                ->pluck('id')
                ->all();

            $updatedVariantIds = [];

            foreach ($data->variants as $variant) {
                if ($variant->id === null) {
                    $createdVariant = $this->productVariantRepository->create(
                        productId: $product->id,
                        data: $variant,
                    );

                    $updatedVariantIds[] = $createdVariant->id;

                    continue;
                }

                $productVariant = $this->productVariantRepository
                    ->findByProductIdAndId(
                        productId: $product->id,
                        id: $variant->id,
                    );

                $this->productVariantRepository->update(
                    productVariant: $productVariant,
                    data: $variant,
                );

                $updatedVariantIds[] = $variant->id;
            }

            foreach ($existingVariantIds as $existingVariantId) {
                if (! in_array($existingVariantId, $updatedVariantIds, true)) {
                    $productVariant = $this->productVariantRepository->find(
                        $existingVariantId
                    );

                    $this->productVariantRepository->delete($productVariant);
                }
            }

            return $product;
        });

        return new ProductData(
            id: $product->id,
            slug: $product->slug,
            isActive: $product->is_active,
            sortOrder: $product->sort_order,
        );
    }

    public function find(int $id): ProductData
    {
        $product = $this->productRepository->find($id);

        return new ProductData(
            id: $product->id,
            slug: $product->slug,
            isActive: $product->is_active,
            sortOrder: $product->sort_order,
        );
    }

    public function delete(int $id): void
    {
        $product = $this->productRepository->find($id);

        $this->productRepository->delete($product);
    }
}
