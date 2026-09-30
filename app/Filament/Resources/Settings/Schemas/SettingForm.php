<?php

namespace App\Filament\Resources\Settings\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class SettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('key')
                    ->label('Ключ')
                    ->placeholder('phone')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),

                Select::make('type')
                    ->label('Тип значения')
                    ->options([
                        'text' => 'Обычный текст',
                        'textarea' => 'Большой текст',
                        'image' => 'Изображение',
                    ])
                    ->default('text')
                    ->required()
                    ->live(),

                TextInput::make('value')
                    ->label('Значение')
                    ->required()
                    ->visible(fn (Get $get): bool => $get('type') === 'text'),

                Textarea::make('value')
                    ->label('Значение')
                    ->rows(5)
                    ->required()
                    ->columnSpanFull()
                    ->visible(fn (Get $get): bool => $get('type') === 'textarea'),

                FileUpload::make('value')
                    ->label('Изображение')
                    ->image()
                    ->disk('public')
                    ->directory('settings')
                    ->visibility('public')
                    ->required()
                    ->columnSpanFull()
                    ->visible(fn (Get $get): bool => $get('type') === 'image'),
            ])
            ->columns(1);
    }
}