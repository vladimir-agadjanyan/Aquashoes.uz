<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Данные клиента')
                    ->schema([
                        TextInput::make('customer_name')
                            ->label('Имя')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('customer_phone')
                            ->label('Телефон')
                            ->required()
                            ->maxLength(30),

                        TextInput::make('customer_email')
                            ->label('Email')
                            ->email()
                            ->maxLength(255),

                        Textarea::make('delivery_address')
                            ->label('Адрес доставки')
                            ->rows(3),
                    ])
                    ->columns(1),

                Section::make('Информация о заказе')
                    ->schema([
                        TextInput::make('order_number')
                            ->label('№ заказа')
                            ->disabled(),

                        Select::make('status')
                            ->label('Статус заказа')
                            ->options(
                                collect(OrderStatus::cases())
                                    ->mapWithKeys(
                                        fn (OrderStatus $status): array => [
                                            $status->value => $status->label(),
                                        ]
                                    )
                                    ->all()
                            )
                            ->required(),

                        Select::make('payment_status')
                            ->label('Статус оплаты')
                            ->options(
                                collect(PaymentStatus::cases())
                                    ->mapWithKeys(
                                        fn (PaymentStatus $status): array => [
                                            $status->value => $status->label(),
                                        ]
                                    )
                                    ->all()
                            )
                            ->required(),
                    ])
                    ->columns(1),

                Section::make('Доставка и оплата')
                    ->schema([
                        Select::make('delivery_method')
                            ->label('Способ доставки')
                            ->options([
                                'pickup' => 'Самовывоз',
                                'delivery' => 'Доставка',
                            ])
                            ->required(),

                        Select::make('payment_method')
                            ->label('Способ оплаты')
                            ->options([
                                'cash' => 'Наличными',
                                'cash_on_delivery' => 'При получении',
                                'card' => 'Картой',
                                'online' => 'Онлайн',
                            ])
                            ->required(),
                    ])
                    ->columns(1),

                Section::make('Сумма заказа')
                    ->schema([
                        TextInput::make('subtotal')
                            ->label('Товары')
                            ->numeric()
                            ->suffix('сум')
                            ->disabled(),

                        TextInput::make('delivery_price')
                            ->label('Доставка')
                            ->numeric()
                            ->suffix('сум')
                            ->disabled(),

                        TextInput::make('total')
                            ->label('Итого')
                            ->numeric()
                            ->suffix('сум')
                            ->disabled(),
                    ])
                    ->columns(1),

                Section::make('Комментарий')
                    ->schema([
                        Textarea::make('comment')
                            ->label('Комментарий к заказу')
                            ->rows(4)
                            ->maxLength(1000),
                    ])
                    ->columns(1),
            ]);
    }
}
