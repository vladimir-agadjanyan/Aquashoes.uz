<?php

namespace App\Services\ProductSize;

use App\DTO\ProductSize\CreateProductSizeData;
use App\DTO\ProductSize\ProductSizeData;
use App\DTO\ProductSize\UpdateProductSizeData;
use App\Repositories\ProductSizeRepository;
use Illuminate\Support\Facades\DB;

class ProductSizeService
{
    public function __construct(
        private readonly ProductSizeRepository $productSizeRepository,
    ) {}

    public function create(CreateProductSizeData $data): ProductSizeData
    {
        $productSize = DB::transaction(function () use ($data) {
            return $this->productSizeRepository->create($data);
        });

        return new ProductSizeData(
            id: $productSize->id,
            name: $productSize->name,
            isActive: $productSize->is_active,
            sortOrder: $productSize->sort_order,
        );
    }

    public function update(UpdateProductSizeData $data): ProductSizeData
    {
        $productSize = DB::transaction(function () use ($data) {
            $productSize = $this->productSizeRepository->find($data->id);

            return $this->productSizeRepository->update(
                productSize: $productSize,
                data: $data,
            );
        });

        return new ProductSizeData(
            id: $productSize->id,
            name: $productSize->name,
            isActive: $productSize->is_active,
            sortOrder: $productSize->sort_order,
        );
    }

    public function find(int $id): ProductSizeData
    {
        $productSize = $this->productSizeRepository->find($id);

        return new ProductSizeData(
            id: $productSize->id,
            name: $productSize->name,
            isActive: $productSize->is_active,
            sortOrder: $productSize->sort_order,
        );
    }

    public function delete(int $id): void
    {
        $productSize = $this->productSizeRepository->find($id);

        $this->productSizeRepository->delete($productSize);
    }
}
