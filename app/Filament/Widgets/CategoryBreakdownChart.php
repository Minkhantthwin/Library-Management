<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use Filament\Widgets\ChartWidget;

class CategoryBreakdownChart extends ChartWidget
{
    protected ?string $heading = 'Borrows by Category';

    protected static ?int $sort = 4;

    protected ?string $pollingInterval = '30s';

    protected int|string|array $columnSpan = 1;

    protected function getData(): array
    {
        $categories = Category::withCount(['books as active_borrows_count' => function ($query) {
            $query->whereHas('borrows', fn ($q) => $q->where('status', 'borrowed'));
        }])->get();

        return [
            'datasets' => [
                [
                    'data' => $categories->pluck('active_borrows_count')->all(),
                    'backgroundColor' => [
                        '#b83504', '#f59e0b', '#10b981', '#3b82f6',
                        '#8b5cf6', '#ec4899', '#6b7280', '#14b8a6',
                    ],
                ],
            ],
            'labels' => $categories->pluck('name')->all(),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
