<?php

namespace App\Filament\User\Widgets;

use App\Models\Borrow;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ActiveBorrowsTable extends TableWidget
{
    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 3;

    protected static ?string $heading = 'My Active Borrows';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                fn (): Builder => Borrow::query()
                    ->where('user_id', Auth::id())
                    ->whereIn('status', ['borrowed', 'overdue'])
                    ->with('book')
                    ->orderBy('due_date')
            )
            ->columns([
                TextColumn::make('book.title')
                    ->label('Book')
                    ->limit(40),
                TextColumn::make('borrowed_at')
                    ->label('Borrowed On')
                    ->date()
                    ->visibleFrom('sm'),
                TextColumn::make('due_date')
                    ->label('Due Date')
                    ->date()
                    ->description(fn (Borrow $record): string => $record->due_date->isPast()
                        ? 'Overdue by '.$record->due_date->diffForHumans(syntax: true)
                        : 'Due '.$record->due_date->diffForHumans()),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'borrowed' => 'primary',
                        'overdue' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->paginated(false);
    }
}
