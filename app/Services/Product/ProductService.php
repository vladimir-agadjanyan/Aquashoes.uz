<?php

namespace App\Services\Product;

use App\DTO\Product\CreateProductData;
use App\DTO\Product\ProductData;
use App\DTO\Product\ProductMediaData;
use App\DTO\Product\ProductShowData;
use App\DTO\Product\UpdateProductData;
use App\DTO\ProductPrice\CreateProductPriceData;
use App\DTO\ProductPrice\UpdateProductPriceData;
use App\Models\Product;
use App\Repositories\ProductMediaRepository;
use App\Repositories\ProductPriceRepository;
use App\Repositories\ProductRepository;
use App\Repositories\ProductTranslationRepository;
use App\Repositories\ProductVariantRepository;
use App\Services\ProductPrice\ProductPriceService;
use App\Services\Review\ReviewService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductService
{
    public function __construct(
        private readonly ProductRepository $productRepository,
        private readonly ProductTranslationRepository $productTranslationRepository,
        private readonly ProductVariantRepository $productVariantRepository,
        private readonly ProductMediaRepository $productMediaRepository,
        private readonly ProductPriceRepository $productPriceRepository,
        private readonly ProductPriceService $productPriceService,
        private readonly ReviewService $reviewService,
    ) {}

    public function getShowData(Product $product): ProductShowData
    {
        $product->load([
            'category.translations',
            'translations',
            'prices',
            'media',
            'variants.productSize',
            'variants.productColor',
            'colors.translations',
        ]);

        $translation = $product->translations
            ->firstWhere('locale', 'ru');

        $categoryTranslation = $product->category?->translations
            ->firstWhere('locale', 'ru');

        $prices = $product->prices
            ->where('is_active', true)
            ->sortBy('sort_order')
            ->values();

        $price = $prices->first();

        $discountPercent = null;

        if ($price?->sale_price && $price->price > 0) {
            $discountPercent = round(
                (1 - $price->sale_price / $price->price) * 100
            );
        }

        $media = $product->media
            ->sortBy('sort_order')
            ->map(fn ($media) => [
                'id' => $media->id,
                'type' => $media->type,
                'path' => $media->path,
                'is_main' => $media->is_main,
                'color_id' => $media->product_color_id,
            ])
            ->values();

        $videoExtensions = [
            'mp4',
            'mov',
            'webm',
        ];

        $images = $media
            ->filter(function (array $media) use ($videoExtensions) {
                $extension = strtolower(
                    pathinfo(
                        $media['path'],
                        PATHINFO_EXTENSION
                    )
                );

                return $media['type'] === 'image'
                    || ! in_array($extension, $videoExtensions, true);
            })
            ->values();

        $videos = $media
            ->filter(function (array $media) use ($videoExtensions) {
                $extension = strtolower(
                    pathinfo(
                        $media['path'],
                        PATHINFO_EXTENSION
                    )
                );

                return $media['type'] === 'video'
                    || in_array($extension, $videoExtensions, true);
            })
            ->values();

        $variants = $product->variants
            ->where('is_active', true)
            ->sortBy('sort_order')
            ->map(fn ($variant) => [
                'id' => $variant->id,
                'size' => $variant->productSize->name,
                'size_id' => $variant->product_size_id,
                'color_id' => $variant->product_color_id,
                'sku' => $variant->sku,
                'stock' => $variant->stock,
            ])
            ->values();

        $selectedVariant = $variants
            ->first(
                fn (array $variant) => $variant['stock'] > 0
            );

        $colors = $product->colors
            ->where('is_active', true)
            ->sortBy('sort_order')
            ->map(fn ($color) => [
                'id' => $color->id,
                'slug' => $color->slug,
                'name' => $color->translations
                    ->firstWhere('locale', 'ru')
                    ?->name,
                'hex' => $color->hex,
            ])
            ->filter(
                fn (array $color) => $color['name'] !== null
            )
            ->values();

        $reviews = $this->reviewService
            ->getApprovedReviews($product->id);

        $rating = $this->reviewService
            ->getRating($product->id);

        $mainMedia = $images
            ->first(
                fn (array $media) => $media['is_main']
            )
            ?? $images->first();

        $recommendations = $this->productRepository
            ->getRecommendations(
                productId: $product->id,
                categoryId: $product->category_id,
            )
            ->map(function (Product $recommendation) {
                $recommendationTranslation = $recommendation->translations
                    ->firstWhere('locale', 'ru');

                $recommendationMedia = $recommendation->media
                    ->sortBy('sort_order')
                    ->filter(
                        fn ($media) => $media->type === 'image'
                    );

                $recommendationMainMedia = $recommendationMedia
                    ->first(
                        fn ($media) => $media->is_main
                    )
                    ?? $recommendationMedia->first();

                $recommendationPrice = $recommendation->prices
                    ->where('is_active', true)
                    ->sortBy('sort_order')
                    ->first();

                $recommendationDiscountPercent = null;

                if (
                    $recommendationPrice?->sale_price
                    && $recommendationPrice->price > 0
                ) {
                    $recommendationDiscountPercent = round(
                        (
                            1
                            - $recommendationPrice->sale_price
                                / $recommendationPrice->price
                        ) * 100
                    );
                }

                return [
                    'id' => $recommendation->id,
                    'name' => $recommendationTranslation?->name,
                    'short_description' => $recommendationTranslation?->short_description,
                    'slug' => $recommendation->slug,
                    'image' => $recommendationMainMedia?->path,
                    'price' => $recommendationPrice?->price,
                    'sale_price' => $recommendationPrice?->sale_price,
                    'discount_percent' => $recommendationDiscountPercent,
                ];
            })
            ->values();

        return new ProductShowData(
            product: $product,
            translation: $translation,
            category: $categoryTranslation,
            price: $price,
            prices: $prices,
            discountPercent: $discountPercent,
            media: $media,
            images: $images,
            videos: $videos,
            mainMedia: $mainMedia,
            variants: $variants,
            colors: $colors,
            selectedVariant: $selectedVariant,
            recommendations: $recommendations,
            reviews: $reviews,
            rating: $rating,
        );
    }

    public function create(CreateProductData $data): ProductData
    {
        $russianTranslation = collect($data->translations)
            ->firstWhere('locale', 'ru');

        $data = new CreateProductData(
            categoryId: $data->categoryId,
            translations: $data->translations,
            variants: $data->variants,
            media: $data->media,
            prices: $data->prices,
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

            $prices = [];

            foreach ($data->prices as $price) {
                $prices[] = new CreateProductPriceData(
                    productId: $product->id,
                    minQuantity: $price->minQuantity,
                    maxQuantity: $price->maxQuantity,
                    price: $price->price,
                    salePrice: $price->salePrice,
                    isActive: $price->isActive,
                    sortOrder: $price->sortOrder,
                );
            }

            $this->productPriceService->validateRanges(
                productId: $product->id,
                prices: $prices,
            );

            foreach ($prices as $price) {
                $this->productPriceRepository->create($price);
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

            /*
             * Translations
             */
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

            /*
             * Variants
             */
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

            /*
             * Media
             */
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

            /*
             * Prices
             */
            $prices = [];

            foreach ($data->prices as $price) {
                $prices[] = $price;
            }

            $this->productPriceService->validateRanges(
                productId: $product->id,
                prices: $prices,
            );

            $existingPrices = $this->productPriceRepository
                ->getByProductId($product->id);

            $existingPriceIds = $existingPrices
                ->pluck('id')
                ->all();

            $updatedPriceIds = [];

            foreach ($prices as $price) {
                if ($price->id === null || $price->id === 0) {
                    $createdPrice = $this->productPriceRepository->create(
                        new CreateProductPriceData(
                            productId: $product->id,
                            minQuantity: $price->minQuantity,
                            maxQuantity: $price->maxQuantity,
                            price: $price->price,
                            salePrice: $price->salePrice,
                            isActive: $price->isActive,
                            sortOrder: $price->sortOrder,
                        )
                    );

                    $updatedPriceIds[] = $createdPrice->id;

                    continue;
                }

                $productPrice = $this->productPriceRepository->find(
                    $price->id
                );

                $updatedPrice = $this->productPriceRepository->update(
                    productPrice: $productPrice,
                    data: new UpdateProductPriceData(
                        id: $productPrice->id,
                        productId: $product->id,
                        minQuantity: $price->minQuantity,
                        maxQuantity: $price->maxQuantity,
                        price: $price->price,
                        salePrice: $price->salePrice,
                        isActive: $price->isActive,
                        sortOrder: $price->sortOrder,
                    ),
                );

                $updatedPriceIds[] = $updatedPrice->id;
            }

            foreach ($existingPriceIds as $existingPriceId) {
                if (! in_array($existingPriceId, $updatedPriceIds, true)) {
                    $productPrice = $this->productPriceRepository->find(
                        $existingPriceId
                    );

                    $this->productPriceRepository->delete($productPrice);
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
