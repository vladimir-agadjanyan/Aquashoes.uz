<?php

namespace App\Exports;

use App\Models\Product;
use App\Models\ProductColor;
use App\Models\ProductVariant;
use App\Models\ProductSize;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class InventoryExport implements
    FromCollection,
    WithHeadings,
    WithCustomStartCell,
    WithEvents,
    WithStyles,
    ShouldAutoSize
{
    private ?Collection $exportedVariants = null;

    public function __construct(
        private readonly Builder $query,
        private readonly array $filters = [],
    ) {}

    public function collection(): Collection
    {
        $this->exportedVariants = $this->query
            ->with([
                'product.translations',
                'productColor.translations',
                'productSize',
            ])
            ->get();

        return $this->exportedVariants->map(
            function (ProductVariant $variant): array {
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
            }
        );
    }

    public function headings(): array
    {
        return [
            'Товар',
            'Цвет',
            'Размер',
            'SKU',
            'Остаток',
            'Активен',
        ];
    }

    public function startCell(): string
    {
        return 'A6';
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            6 => [
                'font' => [
                    'bold' => true,
                ],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event): void {
                $sheet = $event->sheet->getDelegate();

                $sheet->setCellValue('A1', 'Отчёт по складу');

                $sheet->setCellValue(
                    'A2',
                    'Дата экспорта'
                );

                $sheet->setCellValue(
                    'B2',
                    now()->format('d.m.Y H:i')
                );

                $sheet->setCellValue(
                    'A3',
                    'Применённые фильтры'
                );

                $sheet->setCellValue(
                    'B3',
                    $this->getFiltersText()
                );

                $sheet->setCellValue(
                    'A4',
                    'Экспортировано'
                );

                $sheet->setCellValue(
                    'B4',
                    $this->exportedVariants?->count() ?? 0
                );

                $sheet->getStyle('A1:B4')
                    ->getAlignment()
                    ->setVertical('center');

                $sheet->getStyle('A1')
                    ->getFont()
                    ->setBold(true)
                    ->setSize(14);

                $sheet->getStyle('A2:A4')
                    ->getFont()
                    ->setBold(true);

                $sheet->getStyle('A6:F6')
                    ->getFont()
                    ->setBold(true);

                $sheet->freezePane('A7');
            },
        ];
    }

    private function getFiltersText(): string
    {
        $filters = [];

        $productId = $this->filters['product_id']['value'] ?? null;

        if (filled($productId)) {
            $product = Product::with('translations')->find($productId);

            $filters[] = 'Товар: ' . (
                $product
                    ?->translations
                    ->firstWhere('locale', 'ru')
                    ?->name
                ?? 'Товар #' . $productId
            );
        }

        $colorId = $this->filters['product_color_id']['value'] ?? null;

        if (filled($colorId)) {
            $color = ProductColor::with('translations')->find($colorId);

            $filters[] = 'Цвет: ' . (
                $color
                    ?->translations
                    ->firstWhere('locale', 'ru')
                    ?->name
                ?? $color?->slug
                ?? 'Цвет #' . $colorId
            );
        }

        $sizeId = $this->filters['product_size_id']['value'] ?? null;

        if (filled($sizeId)) {
            $size = ProductSize::query()
                ->where('id', $sizeId)
                ->first();
                    
            $filters[] = 'Размер: ' . (
                $size?->name
                ?? 'Размер #' . $sizeId
            );
        }

        $stockStatus = $this->filters['stock_status']['value'] ?? null;

        if (filled($stockStatus)) {
            $filters[] = 'Наличие: ' . match ($stockStatus) {
                'in_stock' => 'В наличии',
                'low_stock' => 'Мало',
                'out_of_stock' => 'Нет в наличии',
                default => $stockStatus,
            };
        }

        return $filters
            ? implode('; ', $filters)
            : 'Не применялись';
    }
}