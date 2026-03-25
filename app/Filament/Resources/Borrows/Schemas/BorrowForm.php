<?php

namespace App\Filament\Resources\Borrows\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BorrowForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Borrow Details')
                    ->columns(2)
                    ->schema([
                        Select::make('user_id')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('book_id')
                            ->relationship('book', 'title')
                            ->searchable()
                            ->preload()
                            ->required(),
                        DatePicker::make('due_date')
                            ->required()
                            ->default(now()->addDays(14))
                            ->minDate(fn (string $operation): ?string => $operation === 'create' ? now()->format('Y-m-d') : null),
                        Select::make('status')
                            ->options([
                                'borrowed' => 'Borrowed',
                                'returned' => 'Returned',
                                'overdue' => 'Overdue',
                            ])
                            ->required()
                            ->default('borrowed')
                            ->visibleOn('edit'),
                    ]),
                Section::make('Notes')
                    ->schema([
                        Textarea::make('notes')
                            ->columnSpanFull()
                            ->rows(3),
                    ]),
            ]);
    }
}
