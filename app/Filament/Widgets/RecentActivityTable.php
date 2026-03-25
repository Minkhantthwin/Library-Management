<?php

namespace App\Filament\Widgets;

use App\Models\Borrow;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class RecentActivityTable extends TableWidget
{
    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 5;

    protected static ?string $heading = 'Recent Activity';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                fn (): Builder => Borrow::query()
                    ->with(['user', 'book'])
                    ->latest('updated_at')
                    ->limit(10)
            )
            ->columns([
                TextColumn::make('updated_at')
                    ->label('Time')
                    ->since(),
                TextColumn::make('user.name')
                    ->label('Student'),
                TextColumn::make('book.title')
                    ->label('Book')
                    ->limit(30),
                TextColumn::make('status')
                    ->label('Action')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'borrowed' => 'primary',
                        'returned' => 'success',
                        'overdue' => 'danger',
                    }),
            ])
            ->paginated(false);
    }
}
