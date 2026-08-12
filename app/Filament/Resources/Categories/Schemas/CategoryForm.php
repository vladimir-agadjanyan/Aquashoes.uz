<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Schema;

class CategoryForm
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

                                Textarea::make('translations.ru.description')
                                    ->label('Описание')
                                    ->required()
                                    ->rows(4),
                            ]),

                        Tabs\Tab::make('O‘zbekcha')
                            ->schema([
                                TextInput::make('translations.uz.name')
                                    ->label('Название')
                                    ->required()
                                    ->maxLength(255),

                                Textarea::make('translations.uz.description')
                                    ->label('Описание')
                                    ->required()
                                    ->rows(4),
                            ]),

                        Tabs\Tab::make('English')
                            ->schema([
                                TextInput::make('translations.en.name')
                                    ->label('Название')
                                    ->required()
                                    ->maxLength(255),

                                Textarea::make('translations.en.description')
                                    ->label('Описание')
                                    ->required()
                                    ->rows(4),
                            ]),
                    ])
                    ->columnSpanFull(),

                TextInput::make('sort_order')
                    ->label('Порядок сортировки')
                    ->numeric()
                    ->integer()
                    ->default(0)
                    ->required()
                    ->columnSpanFull(),

                Toggle::make('is_active')
                    ->label('Активна')
                    ->default(true)
                    ->columnSpanFull(),
            ]);
    }
}
