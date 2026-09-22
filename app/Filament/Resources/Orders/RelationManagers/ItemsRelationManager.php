<?php

namespace App\Filament\Resources\Orders\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    protected static ?string $title = 'Товары заказа';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('product_name')
            ->columns([

                TextColumn::make('product_name')
                    ->label('Товар')
                    ->searchable()
                    ->wrap(),

                TextColumn::make('color_name')
                    ->label('Цвет')
                    ->placeholder('—'),

                TextColumn::make('size_name')
                    ->label('Размер')
                    ->placeholder('—'),

                TextColumn::make('sku')
                    ->label('SKU')
                    ->copyable()
                    ->placeholder('—'),

                TextColumn::make('quantity')
                    ->label('Количество')
                    ->alignCenter()
                    ->sortable(),

                TextColumn::make('price')
                    ->label('Цена')
                    ->formatStateUsing(
                        fn ($state): string => number_format(
                            (float) $state,
                            0,
                            ',',
                            ' ',
                        ).' сум'
                    )
                    ->sortable(),

                TextColumn::make('total')
                    ->label('Сумма')
                    ->formatStateUsing(
                        fn ($state): string => number_format(
                            (float) $state,
                            0,
                            ',',
                            ' ',
                        ).' сум'
                    )
                    ->sortable()
                    ->weight('bold'),

            ])

            ->filters([])

            ->headerActions([])

            ->recordActions([])

            ->toolbarActions([]);
    }
}
