<?php

namespace App\Filament\Resources\Products\Tables;

use App\Models\Product;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(
                fn (Builder $query) => $query
                    ->with([
                        'translations',
                        'category.translations',
                    ])
                    ->withCount('variants')
            )
            ->defaultSort('id', 'desc')

            ->columns([

                TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                TextColumn::make('name_ru')
                    ->label('Название')
                    ->state(
                        fn (Product $record): ?string => $record
                            ->translations
                            ->firstWhere('locale', 'ru')
                            ?->name
                    )
                    ->searchable(
                        query: function (
                            Builder $query,
                            string $search
                        ): Builder {
                            return $query->whereHas(
                                'translations',
                                fn (Builder $query) => $query
                                    ->where('locale', 'ru')
                                    ->where(
                                        'name',
                                        'like',
                                        "%{$search}%"
                                    )
                            );
                        }
                    )
                    ->wrap(),

                TextColumn::make('category_name')
                    ->label('Категория')
                    ->state(
                        fn (Product $record): ?string => $record
                            ->category
                            ?->translations
                            ->firstWhere('locale', 'ru')
                            ?->name
                    )
                    ->placeholder('—'),

                TextColumn::make('variants_count')
                    ->label('Варианты')
                    ->sortable(),

                ToggleColumn::make('is_active')
                    ->label('Активен'),

                TextColumn::make('sort_order')
                    ->label('Сортировка')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Дата')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),

            ])

            ->filters([])

            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
