<?php

namespace App\Filament\User\Widgets;

use App\Models\Book;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class PopularBooksTable extends TableWidget
{
    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 5;

    protected static ?string $heading = 'Popular This Month';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                fn (): Builder => Book::query()
                    ->withCount(['borrows as monthly_borrows_count' => function (Builder $query): void {
                        $query->whereMonth('borrowed_at', now()->month)
                            ->whereYear('borrowed_at', now()->year);
                    }])
                    ->having('monthly_borrows_count', '>', 0)
                    ->with(['author'])
                    ->orderByDesc('monthly_borrows_count')
                    ->limit(5)
            )
            ->columns([
                TextColumn::make('title')
                    ->limit(35),
                TextColumn::make('author.name')
                    ->label('Author')
                    ->visibleFrom('sm'),
                TextColumn::make('monthly_borrows_count')
                    ->label('Borrows')
                    ->badge()
                    ->color('primary'),
                TextColumn::make('available_copies')
                    ->label('Available')
                    ->formatStateUsing(fn (Book $record): string => "{$record->available_copies} / {$record->total_copies}")
                    ->color(fn (int $state): string => $state === 0 ? 'danger' : 'success'),
            ])
            ->paginated(false);
    }
}
