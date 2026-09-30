<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ContactMessageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Имя')
                    ->required()
                    ->maxLength(255),

                TextInput::make('contact')
                    ->label('Телефон или Email')
                    ->required()
                    ->maxLength(255),

                TextInput::make('subject')
                    ->label('Тема')
                    ->maxLength(255),

                Textarea::make('message')
                    ->label('Сообщение')
                    ->required()
                    ->rows(7)
                    ->columnSpanFull(),

                Select::make('status')
                    ->label('Статус')
                    ->options([
                        'new' => 'Новое',
                        'in_progress' => 'В работе',
                        'processed' => 'Обработано',
                        'closed' => 'Закрыто',
                    ])
                    ->default('new')
                    ->required(),

                Textarea::make('admin_note')
                    ->label('Заметка администратора')
                    ->rows(5)
                    ->placeholder('Например: связались по телефону, заказ оформлен...')
                    ->columnSpanFull(),
            ])
            ->columns(1);
    }
}