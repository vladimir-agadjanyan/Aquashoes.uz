<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\ProductColor;
use App\Models\ProductSize;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->label('Категория')
                    ->relationship('category', 'slug')
                    ->getOptionLabelFromRecordUsing(
                        fn ($record) => $record->translations
                            ->firstWhere('locale', 'ru')
                            ?->name
                    )
                    ->searchable()
                    ->preload()
                    ->required(),

                Tabs::make('Translations')
                    ->tabs([
                        Tabs\Tab::make('Русский')
                            ->schema([
                                TextInput::make('translations.ru.name')
                                    ->label('Название')
                                    ->required()
                                    ->maxLength(255),

                                RichEditor::make('translations.ru.description')
                                    ->label('Описание')
                                    ->required()
                                    ->columnSpanFull(),
                            ]),

                        Tabs\Tab::make('O‘zbekcha')
                            ->schema([
                                TextInput::make('translations.uz.name')
                                    ->label('Название')
                                    ->required()
                                    ->maxLength(255),

                                RichEditor::make('translations.uz.description')
                                    ->label('Описание')
                                    ->required()
                                    ->columnSpanFull(),
                            ]),

                        Tabs\Tab::make('English')
                            ->schema([
                                TextInput::make('translations.en.name')
                                    ->label('Название')
                                    ->required()
                                    ->maxLength(255),

                                RichEditor::make('translations.en.description')
                                    ->label('Описание')
                                    ->required()
                                    ->columnSpanFull(),
                            ]),
                    ])
                    ->columnSpanFull(),

                FileUpload::make('media')
                    ->label('Фотографии и видео товара')
                    ->multiple()
                    ->reorderable()
                    ->appendFiles()
                    ->acceptedFileTypes([
                        'image/jpeg',
                        'image/png',
                        'image/webp',
                        'video/mp4',
                        'video/quicktime',
                        'video/webm',
                    ])
                    ->disk('public')
                    ->directory('products')
                    ->panelLayout('grid')
                    ->imagePreviewHeight('180')
                    ->removeUploadedFileButtonPosition('top-right')
                    ->columnSpanFull(),

                Repeater::make('prices')
                    ->label('Цены по количеству')
                    ->schema([
                        Hidden::make('id'),

                        TextInput::make('min_quantity')
                            ->label('От количества')
                            ->numeric()
                            ->integer()
                            ->minValue(1)
                            ->required(),

                        TextInput::make('max_quantity')
                            ->label('До количества')
                            ->numeric()
                            ->integer()
                            ->minValue(1)
                            ->nullable()
                            ->helperText('Оставьте пустым для последнего диапазона'),

                        TextInput::make('price')
                            ->label('Цена')
                            ->numeric()
                            ->minValue(0)
                            ->step(0.01)
                            ->required(),

                        TextInput::make('sale_price')
                            ->label('Цена со скидкой')
                            ->numeric()
                            ->minValue(0)
                            ->step(0.01)
                            ->nullable(),

                        Toggle::make('is_active')
                            ->label('Активна')
                            ->default(true),
                    ])
                    ->columns(5)
                    ->defaultItems(1)
                    ->addActionLabel('Добавить диапазон')
                    ->reorderable()
                    ->columnSpanFull(),

                Repeater::make('variants')
                    ->label('Варианты товара')
                    ->schema([
                        Select::make('product_color_id')
                            ->label('Цвет')
                            ->options(
                                ProductColor::query()
                                    ->with('translations')
                                    ->get()
                                    ->mapWithKeys(
                                        fn (ProductColor $color) => [
                                            $color->id => $color->translations
                                                ->firstWhere('locale', 'ru')
                                                ?->name,
                                        ]
                                    )
                                    ->toArray()
                            )
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('product_size_id')
                            ->label('Размер')
                            ->options(
                                ProductSize::query()
                                    ->orderBy('sort_order', 'asc')
                                    ->get()
                                    ->mapWithKeys(
                                        fn (ProductSize $size) => [
                                            $size->id => $size->name,
                                        ]
                                    )
                                    ->toArray()
                            )
                            ->searchable()
                            ->preload()
                            ->required(),

                        TextInput::make('sku')
                            ->label('SKU')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('stock')
                            ->label('Остаток')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(0)
                            ->required(),

                        Toggle::make('is_active')
                            ->label('Активен')
                            ->default(true),
                    ])
                    ->columns(4)
                    ->defaultItems(1)
                    ->addActionLabel('Добавить вариант')
                    ->columnSpanFull(),
            ]);
    }
}