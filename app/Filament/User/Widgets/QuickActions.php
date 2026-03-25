<?php

namespace App\Filament\User\Widgets;

use Filament\Widgets\Widget;

class QuickActions extends Widget
{
    protected string $view = 'filament.user.widgets.quick-actions';

    protected static ?int $sort = 5;

    protected int|string|array $columnSpan = 1;
}
