<?php

namespace App\Filament\Widgets;

use App\Models\Borrow;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class BorrowTrendsChart extends ChartWidget
{
    protected ?string $heading = 'Borrow Trends';

    protected static ?int $sort = 2;

    protected ?string $pollingInterval = '30s';

    protected int|string|array $columnSpan = 'full';

    protected function getData(): array
    {
        $months = collect(range(11, 0))->map(fn (int $i) => Carbon::now()->subMonths($i));

        $borrows = Borrow::selectRaw('MONTH(borrowed_at) as month, YEAR(borrowed_at) as year, COUNT(*) as total')
            ->where('borrowed_at', '>=', now()->subMonths(12))
            ->groupByRaw('YEAR(borrowed_at), MONTH(borrowed_at)')
            ->get()
            ->keyBy(fn ($item) => $item->year.'-'.$item->month);

        $returns = Borrow::selectRaw('MONTH(returned_at) as month, YEAR(returned_at) as year, COUNT(*) as total')
            ->whereNotNull('returned_at')
            ->where('returned_at', '>=', now()->subMonths(12))
            ->groupByRaw('YEAR(returned_at), MONTH(returned_at)')
            ->get()
            ->keyBy(fn ($item) => $item->year.'-'.$item->month);

        return [
            'datasets' => [
                [
                    'label' => 'Borrows',
                    'data' => $months->map(fn (Carbon $m) => $borrows->get($m->year.'-'.$m->month)?->total ?? 0)->values()->all(),
                    'borderColor' => '#b83504',
                    'backgroundColor' => 'rgba(184, 53, 4, 0.1)',
                    'fill' => true,
                ],
                [
                    'label' => 'Returns',
                    'data' => $months->map(fn (Carbon $m) => $returns->get($m->year.'-'.$m->month)?->total ?? 0)->values()->all(),
                    'borderColor' => '#9ca3af',
                    'backgroundColor' => 'rgba(156, 163, 175, 0.1)',
                    'fill' => true,
                ],
            ],
            'labels' => $months->map(fn (Carbon $m) => $m->format('M Y'))->values()->all(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
