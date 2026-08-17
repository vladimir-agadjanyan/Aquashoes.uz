<?php

namespace App\Services\ProductMedia;

use App\DTO\Product\ProductMediaData;
use App\Repositories\ProductMediaRepository;
use Illuminate\Support\Facades\DB;

class ProductMediaService
{
    public function __construct(
        private readonly ProductMediaRepository $productMediaRepository,
    ) {}

    public function create(ProductMediaData $data): ProductMediaData
    {
        $media = DB::transaction(function () use ($data) {
            return $this->productMediaRepository->create($data);
        });

        return new ProductMediaData(
            id: $media->id,
            productId: $media->product_id,
            type: $media->type,
            path: $media->path,
            sortOrder: $media->sort_order,
            isMain: $media->is_main,
        );
    }

    public function update(ProductMediaData $data): ProductMediaData
    {
        $media = DB::transaction(function () use ($data) {
            $media = $this->productMediaRepository->find($data->id);

            return $this->productMediaRepository->update(
                productMedia: $media,
                data: $data,
            );
        });

        return new ProductMediaData(
            id: $media->id,
            productId: $media->product_id,
            type: $media->type,
            path: $media->path,
            sortOrder: $media->sort_order,
            isMain: $media->is_main,
        );
    }

    public function delete(int $id): void
    {
        $media = $this->productMediaRepository->find($id);

        DB::transaction(function () use ($media) {
            $this->productMediaRepository->delete($media);
        });
    }
}
