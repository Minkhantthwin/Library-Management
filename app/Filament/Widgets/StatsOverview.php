<?php

namespace App\Filament\Widgets;

use App\Models\Attendance;
use App\Models\Book;
use App\Models\Borrow;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $pollingInterval = '30s';

    protected function getStats(): array
    {
        return [
            Stat::make('Total Books', Book::count())
                ->description('Books in the library')
                ->descriptionIcon('heroicon-o-book-open')
                ->color('info'),

            Stat::make('Active Borrows', Borrow::where('status', 'borrowed')->count())
                ->description('Currently checked out')
                ->descriptionIcon('heroicon-o-arrow-up-tray')
                ->color('primary'),

            Stat::make('Overdue Returns', Borrow::where('status', 'overdue')->count())
                ->description('Past due date')
                ->descriptionIcon('heroicon-o-exclamation-triangle')
                ->color('danger'),

            Stat::make('Today\'s Visitors', Attendance::whereDate('clock_in', today())->count())
                ->description('Clocked in today')
                ->descriptionIcon('heroicon-o-user-group')
                ->color('success'),
        ];
    }
}
