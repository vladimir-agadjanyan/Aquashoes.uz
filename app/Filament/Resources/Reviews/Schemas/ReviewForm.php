<?php

namespace App\Filament\Resources\Reviews\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ReviewForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('product_name')
                    ->label('Товар')
                    ->formatStateUsing(
                        fn ($record): string =>
                            $record->product?->translations
                                ?->firstWhere('locale', 'ru')
                                ?->name
                            ?? "Товар #{$record->product_id}"
                    )
                    ->disabled()
                    ->dehydrated(false),

                Select::make('user_id')
                    ->label('Пользователь')
                    ->relationship('user', 'name')
                    ->required(),

                TextInput::make('rating')
                    ->label('Оценка')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(5)
                    ->required(),

                Textarea::make('text')
                    ->label('Отзыв')
                    ->required()
                    ->minLength(10)
                    ->maxLength(1000)
                    ->rows(6),

                Select::make('status')
                    ->label('Статус')
                    ->options([
                        'pending' => 'На модерации',
                        'approved' => 'Одобрен',
                        'rejected' => 'Отклонён',
                    ])
                    ->required(),
            ]);
    }
}