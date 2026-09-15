<?php

namespace App\Filament\Resources\Reviews\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use App\Models\Review;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;

class ReviewsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(
                fn ($query) => $query->with([
                    'product.translations',
                ])
            )
            
            ->columns([
                TextColumn::make('product_id')
                    ->label('Товар')
                    ->formatStateUsing(
                        fn (Review $record): string =>
                            $record->product?->translations
                                ?->firstWhere('locale', 'ru')
                                ?->name
                            ?? '—'
                    )
                    ->searchable()
                    ->sortable(),

                TextColumn::make('user.name')
                    ->label('Пользователь')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('rating')
                    ->label('Оценка')
                    ->sortable(),

                TextColumn::make('text')
                    ->label('Отзыв')
                    ->limit(70)
                    ->searchable(),

                TextColumn::make('status')
                    ->label('Статус')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'На модерации',
                        'approved' => 'Одобрен',
                        'rejected' => 'Отклонён',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Дата')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])

            ->filters([
                SelectFilter::make('status')
                    ->label('Статус')
                    ->options([
                        'pending' => 'На модерации',
                        'approved' => 'Одобрен',
                        'rejected' => 'Отклонён',
                    ]),
            ])

            ->recordActions([
                Action::make('approve')
                    ->label('Одобрить')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (Review $record): bool => $record->status === 'pending')
                    ->action(function (Review $record): void {
                        $record->update([
                            'status' => 'approved',
                        ]);
                    }),

                Action::make('reject')
                    ->label('Отклонить')
                    ->icon('heroicon-o-x-mark')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (Review $record): bool => $record->status === 'pending')
                    ->action(function (Review $record): void {
                        $record->update([
                            'status' => 'rejected',
                        ]);
                    }),

                EditAction::make(),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('approve')
                        ->label('Одобрить выбранные')
                        ->icon('heroicon-o-check')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function ($records): void {
                            $records->each(function (Review $review): void {
                                $review->update([
                                    'status' => 'approved',
                                ]);
                            });
                        }),

                    BulkAction::make('reject')
                        ->label('Отклонить выбранные')
                        ->icon('heroicon-o-x-mark')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->action(function ($records): void {
                            $records->each(function (Review $review): void {
                                $review->update([
                                    'status' => 'rejected',
                                ]);
                            });
                        }),

                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}