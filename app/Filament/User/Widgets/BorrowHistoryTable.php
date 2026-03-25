<?php

namespace App\Filament\User\Widgets;

use App\Models\Borrow;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class BorrowHistoryTable extends TableWidget
{
    protected int|string|array $columnSpan = [
        'default' => 'full',
        'md' => 1,
    ];

    protected static ?int $sort = 6;

    protected static ?string $heading = 'Recent Returns';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                fn (): Builder => Borrow::query()
                    ->where('user_id', Auth::id())
                    ->where('status', 'returned')
                    ->with('book')
                    ->latest('returned_at')
                    ->limit(5)
            )
            ->columns([
                TextColumn::make('book.title')
                    ->label('Book')
                    ->limit(30),
                TextColumn::make('borrowed_at')
                    ->label('Borrowed')
                    ->date(),
                TextColumn::make('returned_at')
                    ->label('Returned')
                    ->date(),
            ])
            ->paginated(false);
    }
}
