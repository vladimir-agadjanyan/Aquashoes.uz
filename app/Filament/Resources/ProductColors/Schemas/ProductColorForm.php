<?php

namespace App\Filament\Resources\ProductColors\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Schema;

class ProductColorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Translations')
                    ->tabs([
                        Tabs\Tab::make('Русский')
                            ->schema([
                                TextInput::make('translations.ru.name')
                                    ->label('Название')
                                    ->required()
                                    ->maxLength(255),
                            ]),

                        Tabs\Tab::make('O‘zbekcha')
                            ->schema([
                                TextInput::make('translations.uz.name')
                                    ->label('Название')
                                    ->required()
                                    ->maxLength(255),
                            ]),

                        Tabs\Tab::make('English')
                            ->schema([
                                TextInput::make('translations.en.name')
                                    ->label('Название')
                                    ->required()
                                    ->maxLength(255),
                            ]),
                    ])
                    ->columnSpanFull(),

                ColorPicker::make('hex')
                    ->label('Цвет')
                    ->required()
                    ->columnSpanFull(),

                TextInput::make('sort_order')
                    ->label('Порядок сортировки')
                    ->numeric()
                    ->integer()
                    ->default(0)
                    ->required()
                    ->columnSpanFull(),

                Toggle::make('is_active')
                    ->label('Активен')
                    ->default(true)
                    ->columnSpanFull(),
            ]);
    }
}
