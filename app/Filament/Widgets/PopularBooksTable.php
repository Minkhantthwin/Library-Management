<?php

namespace App\Filament\Widgets;

use App\Models\Book;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class PopularBooksTable extends TableWidget
{
    protected int|string|array $columnSpan = 1;

    protected static ?int $sort = 3;

    protected static ?string $heading = 'Popular Books';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                fn (): Builder => Book::query()
                    ->withCount(['borrows' => fn (Builder $q) => $q->where('borrowed_at', '>=', now()->startOfMonth())])
                    ->orderByDesc('borrows_count')
                    ->limit(5)
            )
            ->columns([
                TextColumn::make('title')
                    ->limit(30),
                TextColumn::make('author.name')
                    ->limit(20),
                TextColumn::make('borrows_count')
                    ->label('Borrowed')
                    ->sortable(),
                TextColumn::make('available_copies')
                    ->label('Available')
                    ->formatStateUsing(fn (Book $record): string => $record->available_copies.'/'.$record->total_copies),
            ])
            ->paginated(false);
    }
}
