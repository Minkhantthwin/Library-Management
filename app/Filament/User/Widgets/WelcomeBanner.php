<?php

namespace App\Filament\User\Widgets;

use App\Models\Attendance;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;

class WelcomeBanner extends Widget
{
    protected string $view = 'filament.user.widgets.welcome-banner';

    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    protected ?string $pollingInterval = '10s';

    public function getOpenAttendance(): ?Attendance
    {
        return Attendance::where('user_id', Auth::id())
            ->whereDate('clock_in', today())
            ->whereNull('clock_out')
            ->latest('clock_in')
            ->first();
    }

    public function clockIn(): void
    {
        Attendance::create([
            'user_id' => Auth::id(),
            'clock_in' => now(),
        ]);
    }

    public function clockOut(): void
    {
        $attendance = $this->getOpenAttendance();

        if ($attendance) {
            $attendance->update(['clock_out' => now()]);
        }
    }
}
