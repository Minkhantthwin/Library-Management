<?php

namespace App\Filament\Resources\Attendances\Pages;

use App\Filament\Resources\Attendances\AttendanceResource;
use App\Models\Attendance;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRecords;
use Filament\Support\Icons\Heroicon;

class ManageAttendances extends ManageRecords
{
    protected static string $resource = AttendanceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('clock_in')
                ->label('Clock In User')
                ->icon(Heroicon::OutlinedArrowLeftOnRectangle)
                ->color('success')
                ->schema([
                    Select::make('user_id')
                        ->label('User')
                        ->options(
                            User::query()
                                ->where('role', 'user')
                                ->whereDoesntHave('attendances', function ($query) {
                                    $query->whereNull('clock_out');
                                })
                                ->pluck('name', 'id')
                        )
                        ->searchable()
                        ->required(),
                ])
                ->action(function (array $data): void {
                    Attendance::create([
                        'user_id' => $data['user_id'],
                        'clock_in' => now(),
                    ]);

                    $userName = User::find($data['user_id'])?->name;

                    Notification::make()
                        ->title('User clocked in')
                        ->body("{$userName} has been clocked in.")
                        ->success()
                        ->send();
                }),
        ];
    }
}
