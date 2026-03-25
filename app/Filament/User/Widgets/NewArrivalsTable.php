<?php

namespace App\Filament\User\Widgets;

use App\Models\Book;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class NewArrivalsTable extends TableWidget
{
    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 4;

    protected static ?string $heading = 'New Arrivals';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                fn (): Builder => Book::query()
                    ->with(['author', 'category'])
                    ->latest()
                    ->limit(5)
            )
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->limit(40),
                TextColumn::make('author.name')
                    ->label('Author')
                    ->visibleFrom('sm'),
                TextColumn::make('category.name')
                    ->label('Category')
                    ->badge()
                    ->visibleFrom('md'),
                TextColumn::make('available_copies')
                    ->label('Available')
                    ->formatStateUsing(fn (Book $record): string => "{$record->available_copies} / {$record->total_copies}")
                    ->color(fn (int $state): string => $state === 0 ? 'danger' : 'success'),
                TextColumn::make('created_at')
                    ->label('Added')
                    ->since(),
            ])
            ->paginated(false);
    }
}
