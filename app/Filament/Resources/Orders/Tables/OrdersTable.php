<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('order_number')
                    ->label('№ заказа')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('bold'),

                TextColumn::make('customer_name')
                    ->label('Клиент')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('customer_phone')
                    ->label('Телефон')
                    ->searchable(),

                TextColumn::make('total')
                    ->label('Сумма')
                    ->formatStateUsing(
                        fn ($state): string => number_format((float) $state, 0, ',', ' ').' сум'
                    )
                    ->sortable(),

                TextColumn::make('delivery_method')
                    ->label('Доставка')
                    ->formatStateUsing(
                        fn (?string $state): string => match ($state) {
                            'pickup' => 'Самовывоз',
                            'delivery' => 'Доставка',
                            default => $state ?? '—',
                        }
                    ),

                TextColumn::make('payment_method')
                    ->label('Способ оплаты')
                    ->formatStateUsing(
                        fn (?string $state): string => match ($state) {
                            'cash' => 'Наличными',
                            'cash_on_delivery' => 'При получении',
                            'card' => 'Картой',
                            'online' => 'Онлайн',
                            default => $state ?? '—',
                        }
                    ),

                TextColumn::make('status')
                    ->label('Статус')
                    ->badge()
                    ->formatStateUsing(
                        fn (OrderStatus $state): string => $state->label()
                    )
                    ->color(
                        fn (OrderStatus $state): string => match ($state) {
                            OrderStatus::PENDING => 'warning',
                            OrderStatus::CONFIRMED => 'info',
                            OrderStatus::PROCESSING => 'primary',
                            OrderStatus::SHIPPED => 'info',
                            OrderStatus::DELIVERED => 'success',
                            OrderStatus::CANCELLED => 'danger',
                        }
                    )
                    ->sortable(),

                TextColumn::make('payment_status')
                    ->label('Статус оплаты')
                    ->badge()
                    ->formatStateUsing(
                        fn (PaymentStatus $state): string => $state->label()
                    )
                    ->color(
                        fn (PaymentStatus $state): string => match ($state) {
                            PaymentStatus::PENDING => 'warning',
                            PaymentStatus::PAID => 'success',
                            PaymentStatus::FAILED => 'danger',
                        }
                    )
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Дата')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),

            ])

            ->filters([

                SelectFilter::make('status')
                    ->label('Статус заказа')
                    ->options(
                        collect(OrderStatus::cases())
                            ->mapWithKeys(
                                fn (OrderStatus $status): array => [
                                    $status->value => $status->label(),
                                ]
                            )
                            ->all()
                    ),

                SelectFilter::make('payment_status')
                    ->label('Статус оплаты')
                    ->options(
                        collect(PaymentStatus::cases())
                            ->mapWithKeys(
                                fn (PaymentStatus $status): array => [
                                    $status->value => $status->label(),
                                ]
                            )
                            ->all()
                    ),

                SelectFilter::make('delivery_method')
                    ->label('Способ доставки')
                    ->options([
                        'pickup' => 'Самовывоз',
                        'delivery' => 'Доставка',
                    ]),

                SelectFilter::make('payment_method')
                    ->label('Способ оплаты')
                    ->options([
                        'cash' => 'Наличными',
                        'cash_on_delivery' => 'При получении',
                        'card' => 'Картой',
                        'online' => 'Онлайн',
                    ]),

            ])

            ->recordActions([
                EditAction::make(),
            ])

            ->defaultSort('created_at', 'desc');
    }
}
