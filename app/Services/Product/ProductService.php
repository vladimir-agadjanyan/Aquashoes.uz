<?php

namespace App\Services\Product;

use App\DTO\Product\CreateProductData;
use App\DTO\Product\ProductData;
use App\DTO\Product\ProductMediaData;
use App\DTO\Product\UpdateProductData;
use App\Repositories\ProductMediaRepository;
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
        private readonly ProductMediaRepository $productMediaRepository,
    ) {}

    public function create(CreateProductData $data): ProductData
    {
        $russianTranslation = collect($data->translations)
            ->firstWhere('locale', 'ru');

        $data = new CreateProductData(
            categoryId: $data->categoryId,
            translations: $data->translations,
            variants: $data->variants,
            media: $data->media,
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

            foreach ($data->media as $media) {
                $mediaData = new ProductMediaData(
                    id: null,
                    productId: $product->id,
                    type: $media->type,
                    path: $media->path,
                    sortOrder: $media->sortOrder,
                    isMain: $media->isMain,
                );

                $this->productMediaRepository->create($mediaData);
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

            $existingMedia = $this->productMediaRepository
                ->getByProductId($product->id);

            $updatedMediaIds = [];

            foreach ($data->media as $media) {
                if ($media->id === null) {
                    $createdMedia = $this->productMediaRepository->create(
                        new ProductMediaData(
                            id: null,
                            productId: $product->id,
                            type: $media->type,
                            path: $media->path,
                            sortOrder: $media->sortOrder,
                            isMain: $media->isMain,
                        )
                    );

                    $updatedMediaIds[] = $createdMedia->id;

                    continue;
                }

                $productMedia = $this->productMediaRepository->find(
                    $media->id
                );

                $this->productMediaRepository->update(
                    productMedia: $productMedia,
                    data: new ProductMediaData(
                        id: $productMedia->id,
                        productId: $product->id,
                        type: $media->type,
                        path: $media->path,
                        sortOrder: $media->sortOrder,
                        isMain: $media->isMain,
                    ),
                );

                $updatedMediaIds[] = $media->id;
            }

            foreach ($existingMedia as $media) {
                if (! in_array($media->id, $updatedMediaIds, true)) {
                    $this->productMediaRepository->delete($media);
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
