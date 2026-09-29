<?php

namespace App\Filament\Resources\Inventories\Tables;

use App\Exports\InventoryExport;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductColor;
use App\Models\ProductSize;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Facades\Excel;

class InventoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(
                fn (Builder $query) => $query->with([
                    'product.translations',
                    'productColor.translations',
                    'productSize',
                ])
            )
            ->defaultSort('stock', 'asc')

            ->columns([
                TextColumn::make('product_name')
                    ->label('Товар')
                    ->state(
                        fn (ProductVariant $record): ?string => $record
                            ->product
                            ?->translations
                            ->firstWhere('locale', 'ru')
                            ?->name
                    )
                    ->wrap(),

                TextColumn::make('color_name')
                    ->label('Цвет')
                    ->state(
                        fn (ProductVariant $record): ?string => $record
                            ->productColor
                            ?->translations
                            ->firstWhere('locale', 'ru')
                            ?->name
                    )
                    ->placeholder('—'),

                TextColumn::make('productSize.name')
                    ->label('Размер')
                    ->placeholder('—'),

                TextColumn::make('sku')
                    ->label('SKU')
                    ->copyable()
                    ->placeholder('—'),

                TextColumn::make('stock')
                    ->label('Остаток')
                    ->badge()
                    ->sortable()
                    ->color(
                        fn (int $state): string => match (true) {
                            $state <= 0 => 'danger',
                            $state <= 5 => 'warning',
                            default => 'success',
                        }
                    ),

                TextColumn::make('is_active')
                    ->label('Активен')
                    ->badge()
                    ->formatStateUsing(
                        fn (bool $state): string => $state
                            ? 'Да'
                            : 'Нет'
                    )
                    ->color(
                        fn (bool $state): string => $state
                            ? 'success'
                            : 'gray'
                    ),
            ])

            ->filters([
                SelectFilter::make('product_id')
                    ->label('Товар')
                    ->options(
                        Product::query()
                            ->with('translations')
                            ->get()
                            ->mapWithKeys(function ($product) {
                                $translation = $product->translations
                                    ->firstWhere('locale', 'ru');

                                return [
                                    $product->id => $translation?->name
                                        ?? 'Товар #' . $product->id,
                                ];
                            })
                            ->toArray()
                    )
                    ->searchable()
                    ->preload()
                    ->query(function (Builder $query, array $data): Builder {
                        if (blank($data['value'] ?? null)) {
                            return $query;
                        }

                        return $query->where(
                            'product_id',
                            $data['value']
                        );
                    }),

                SelectFilter::make('product_color_id')
                    ->label('Цвет')
                    ->options(
                        ProductColor::query()
                            ->with('translations')
                            ->get()
                            ->mapWithKeys(function ($color) {
                                $translation = $color->translations
                                    ->firstWhere('locale', 'ru');

                                return [
                                    $color->id => $translation?->name
                                        ?? $color->slug,
                                ];
                            })
                            ->toArray()
                    )
                    ->searchable()
                    ->preload()
                    ->query(function (Builder $query, array $data): Builder {
                        if (blank($data['value'] ?? null)) {
                            return $query;
                        }

                        return $query->where(
                            'product_color_id',
                            $data['value']
                        );
                    }),

                SelectFilter::make('product_size_id')
                    ->label('Размер')
                    ->options(
                        ProductSize::query()
                            ->orderBy('name', 'asc')
                            ->pluck('name', 'id')
                            ->toArray()
                    )
                    ->searchable()
                    ->preload()
                    ->query(function (Builder $query, array $data): Builder {
                        if (blank($data['value'] ?? null)) {
                            return $query;
                        }

                        return $query->where(
                            'product_size_id',
                            $data['value']
                        );
                    }),

                SelectFilter::make('stock_status')
                    ->label('Наличие')
                    ->options([
                        'in_stock' => 'В наличии',
                        'low_stock' => 'Мало',
                        'out_of_stock' => 'Нет в наличии',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return match ($data['value'] ?? null) {
                            'in_stock' => $query->where('stock', '>', 5),
                            'low_stock' => $query->whereBetween('stock', [1, 5]),
                            'out_of_stock' => $query->where('stock', '<=', 0),

                            default => $query,
                        };
                    }),
            ])

            ->recordActions([])

            ->toolbarActions([
                Action::make('export')
                    ->label('Экспорт в Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(
                        function ($livewire) {
                            return Excel::download(
                                new InventoryExport(
                                    $livewire->getFilteredTableQuery()
                                ),
                                'inventory.xlsx'
                            );
                        }
                    ),
            ]);
    }
}