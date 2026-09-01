<?php

namespace App\Services\ProductPrice;

use App\DTO\ProductPrice\CreateProductPriceData;
use App\DTO\ProductPrice\ProductPriceData;
use App\DTO\ProductPrice\UpdateProductPriceData;
use App\Repositories\ProductPriceRepository;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ProductPriceService
{
    public function __construct(
        private readonly ProductPriceRepository $productPriceRepository,
    ) {}

    public function create(CreateProductPriceData $data): ProductPriceData
    {
        $this->validatePriceData(
            minQuantity: $data->minQuantity,
            maxQuantity: $data->maxQuantity,
            price: $data->price,
            salePrice: $data->salePrice,
        );

        $this->validateQuantityRange(
            productId: $data->productId,
            minQuantity: $data->minQuantity,
            maxQuantity: $data->maxQuantity,
        );

        $productPrice = DB::transaction(function () use ($data) {
            return $this->productPriceRepository->create($data);
        });

        return $this->toData($productPrice);
    }

    public function update(UpdateProductPriceData $data): ProductPriceData
    {
        $this->validatePriceData(
            minQuantity: $data->minQuantity,
            maxQuantity: $data->maxQuantity,
            price: $data->price,
            salePrice: $data->salePrice,
        );

        $this->validateQuantityRange(
            productId: $data->productId,
            minQuantity: $data->minQuantity,
            maxQuantity: $data->maxQuantity,
            exceptId: $data->id,
        );

        $productPrice = DB::transaction(function () use ($data) {
            $productPrice = $this->productPriceRepository->find($data->id);

            return $this->productPriceRepository->update(
                productPrice: $productPrice,
                data: $data,
            );
        });

        return $this->toData($productPrice);
    }

    /**
     * Проверяет весь набор цен товара перед сохранением.
     *
     * @param  CreateProductPriceData[]  $prices
     */
    public function validateRanges(int $productId, array $prices): void
    {
        $normalizedRanges = [];

        foreach ($prices as $price) {
            $this->validatePriceData(
                minQuantity: $price->minQuantity,
                maxQuantity: $price->maxQuantity,
                price: $price->price,
                salePrice: $price->salePrice,
            );

            $normalizedRanges[] = [
                'min' => $price->minQuantity,
                'max' => $price->maxQuantity,
            ];
        }

        usort(
            $normalizedRanges,
            fn (array $a, array $b) => $a['min'] <=> $b['min'],
        );

        foreach ($normalizedRanges as $index => $range) {
            if (
                $range['max'] === null
                && $index !== array_key_last($normalizedRanges)
            ) {
                throw new InvalidArgumentException(
                    'Диапазон без максимального количества должен быть последним.'
                );
            }

            if ($index === 0) {
                continue;
            }

            $previousRange = $normalizedRanges[$index - 1];

            $previousMax = $previousRange['max'] ?? PHP_INT_MAX;

            if ($range['min'] <= $previousMax) {
                throw new InvalidArgumentException(
                    'Диапазоны количества не должны пересекаться.'
                );
            }
        }

        if ($productId < 1) {
            throw new InvalidArgumentException(
                'Товар для цен не указан.'
            );
        }
    }

    private function validatePriceData(int $minQuantity, ?int $maxQuantity, float $price, ?float $salePrice): void
    {
        if ($minQuantity < 1) {
            throw new InvalidArgumentException(
                'Минимальное количество должно быть не меньше 1.'
            );
        }

        if (
            $maxQuantity !== null
            && $maxQuantity < $minQuantity
        ) {
            throw new InvalidArgumentException(
                'Максимальное количество не может быть меньше минимального.'
            );
        }

        if ($price < 0) {
            throw new InvalidArgumentException(
                'Цена не может быть отрицательной.'
            );
        }

        if (
            $salePrice !== null
            && $salePrice < 0
        ) {
            throw new InvalidArgumentException(
                'Цена со скидкой не может быть отрицательной.'
            );
        }

        if (
            $salePrice !== null
            && $salePrice > $price
        ) {
            throw new InvalidArgumentException(
                'Цена со скидкой не может быть больше обычной цены.'
            );
        }
    }

    private function validateQuantityRange(int $productId, int $minQuantity, ?int $maxQuantity, ?int $exceptId = null): void
    {
        $existingPrices = $this->productPriceRepository
            ->getByProductId($productId);

        foreach ($existingPrices as $existingPrice) {
            if (
                $exceptId !== null
                && $existingPrice->id === $exceptId
            ) {
                continue;
            }

            if (
                $existingPrice->max_quantity === null
                && $minQuantity > $existingPrice->min_quantity
            ) {
                throw new InvalidArgumentException(
                    'Нельзя добавить диапазон после открытого диапазона.'
                );
            }

            $newMax = $maxQuantity ?? PHP_INT_MAX;
            $existingMax = $existingPrice->max_quantity ?? PHP_INT_MAX;

            $rangesOverlap = $minQuantity <= $existingMax
                && $existingPrice->min_quantity <= $newMax;

            if ($rangesOverlap) {
                throw new InvalidArgumentException(
                    'Диапазон количества пересекается с существующим диапазоном.'
                );
            }
        }
    }

    private function toData($productPrice): ProductPriceData
    {
        return new ProductPriceData(
            id: $productPrice->id,
            productId: $productPrice->product_id,
            minQuantity: $productPrice->min_quantity,
            maxQuantity: $productPrice->max_quantity,
            price: (float) $productPrice->price,
            salePrice: $productPrice->sale_price !== null
                ? (float) $productPrice->sale_price
                : null,
            isActive: $productPrice->is_active,
            sortOrder: $productPrice->sort_order,
        );
    }
}
