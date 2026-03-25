<?php

namespace App\Filament\Resources\Attendances;

use App\Filament\Resources\Attendances\Pages\ManageAttendances;
use App\Models\Attendance;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AttendanceResource extends Resource
{
    protected static ?string $model = Attendance::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;

    protected static ?string $navigationLabel = 'Attendance';

    protected static ?string $modelLabel = 'Attendance';

    protected static ?string $pluralModelLabel = 'Attendances';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('User')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('user.student_id')
                    ->label('Student ID')
                    ->searchable()
                    ->placeholder('\u2014'),
                TextColumn::make('clock_in')
                    ->label('Clock In')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('clock_out')
                    ->label('Clock Out')
                    ->dateTime()
                    ->sortable()
                    ->placeholder('Still in library'),
                TextColumn::make('duration')
                    ->label('Duration')
                    ->state(function (Attendance $record): string {
                        $end = $record->clock_out ?? now();

                        return $record->clock_in->diffForHumans($end, true, short: true);
                    })
                    ->badge()
                    ->color(fn (Attendance $record): string => $record->clock_out ? 'gray' : 'success'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('user_id')
                    ->label('User')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'clocked_in' => 'Currently In',
                        'clocked_out' => 'Clocked Out',
                    ])
                    ->query(function ($query, array $data) {
                        return match ($data['value']) {
                            'clocked_in' => $query->whereNull('clock_out'),
                            'clocked_out' => $query->whereNotNull('clock_out'),
                            default => $query,
                        };
                    }),
            ])
            ->recordActions([
                Action::make('clock_out')
                    ->label('Clock Out')
                    ->icon(Heroicon::OutlinedArrowRightOnRectangle)
                    ->color('warning')
                    ->requiresConfirmation()
                    ->modalHeading('Clock Out User')
                    ->modalDescription(fn (Attendance $record): string => "Clock out {$record->user->name}? They clocked in at {$record->clock_in->format('M d, Y g:i A')}.")
                    ->visible(fn (Attendance $record): bool => $record->clock_out === null)
                    ->action(function (Attendance $record): void {
                        $record->update(['clock_out' => now()]);

                        Notification::make()
                            ->title('User clocked out')
                            ->body("{$record->user->name} has been clocked out.")
                            ->success()
                            ->send();
                    }),
            ])
            ->defaultSort('clock_in', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageAttendances::route('/'),
        ];
    }
}
