<?php

namespace App\Filament\User\Widgets;

use App\Models\Borrow;
use Filament\Widgets\Widget;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class OverdueAlertBanner extends Widget
{
    protected string $view = 'filament.user.widgets.overdue-alert-banner';

    protected static ?int $sort = 0;

    protected int|string|array $columnSpan = 'full';

    protected ?string $pollingInterval = '60s';

    /**
     * @return Collection<int, Borrow>
     */
    public function getOverdueBooks(): Collection
    {
        return Borrow::where('user_id', Auth::id())
            ->where('status', 'overdue')
            ->with('book')
            ->orderBy('due_date')
            ->get();
    }

    public function dismiss(): void
    {
        session()->put('overdue_alert_dismissed_'.Auth::id(), now()->toDateString());
    }

    public function isDismissed(): bool
    {
        return session('overdue_alert_dismissed_'.Auth::id()) === now()->toDateString();
    }
}
