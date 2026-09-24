<?php

namespace App\Exports;

use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;

class InventoryExport implements FromCollection
{
    public function __construct(
        private readonly Builder $query
    ) {}

    public function collection(): Collection
    {
        return $this->query
            ->with([
                'product.translations',
                'productColor.translations',
                'productSize',
            ])
            ->get()
            ->map(function (ProductVariant $variant): array {
                return [
                    'Товар' => $variant
                        ->product
                        ?->translations
                        ->firstWhere('locale', 'ru')
                        ?->name ?? '—',

                    'Цвет' => $variant
                        ->productColor
                        ?->translations
                        ->firstWhere('locale', 'ru')
                        ?->name ?? '—',

                    'Размер' => $variant
                        ->productSize
                        ?->name ?? '—',

                    'SKU' => $variant->sku ?? '—',

                    'Остаток' => $variant->stock,

                    'Активен' => $variant->is_active
                        ? 'Да'
                        : 'Нет',
                ];
            });
    }
}