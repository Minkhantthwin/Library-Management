<?php

namespace App\Filament\User\Widgets;

use App\Models\Attendance;
use App\Models\Borrow;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class UserStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        $userId = Auth::id();

        $activeBorrows = Borrow::where('user_id', $userId)
            ->where('status', 'borrowed')
            ->count();

        $dueSoon = Borrow::where('user_id', $userId)
            ->where('status', 'borrowed')
            ->where('due_date', '<=', now()->addDays(3))
            ->count();

        $overdue = Borrow::where('user_id', $userId)
            ->where('status', 'overdue')
            ->count();

        $visits = Attendance::where('user_id', $userId)
            ->whereMonth('clock_in', now()->month)
            ->whereYear('clock_in', now()->year)
            ->count();

        $dueSoonColor = match (true) {
            $overdue > 0 => 'danger',
            $dueSoon > 0 => 'warning',
            default => 'success',
        };

        return [
            Stat::make('Books Borrowed', $activeBorrows)
                ->description('Currently held')
                ->descriptionIcon('heroicon-o-book-open')
                ->color('primary'),

            Stat::make('Due Soon', $dueSoon + $overdue)
                ->description($overdue > 0 ? "{$overdue} overdue" : 'Within 3 days')
                ->descriptionIcon('heroicon-o-clock')
                ->color($dueSoonColor),

            Stat::make('Library Visits', $visits)
                ->description('This month')
                ->descriptionIcon('heroicon-o-calendar-days')
                ->color('info'),
        ];
    }
}
