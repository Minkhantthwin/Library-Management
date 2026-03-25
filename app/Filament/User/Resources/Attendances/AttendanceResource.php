<?php

namespace App\Filament\User\Resources\Attendances;

use App\Filament\User\Resources\Attendances\Pages\ManageAttendances;
use App\Models\Attendance;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class AttendanceResource extends Resource
{
    protected static ?string $model = Attendance::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;

    protected static ?string $navigationLabel = 'Attendance Log';

    protected static ?string $modelLabel = 'Attendance';

    protected static ?string $pluralModelLabel = 'Attendance Log';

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
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('user_id', Auth::id()))
            ->columns([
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
                    ->badge()
                    ->state(function (Attendance $record): string {
                        $end = $record->clock_out ?? now();
                        $diff = $record->clock_in->diff($end);

                        return $diff->h > 0
                            ? sprintf('%dh %dm', $diff->h, $diff->i)
                            : sprintf('%dm', $diff->i);
                    })
                    ->color(fn (Attendance $record): string => $record->clock_out ? 'gray' : 'success'),
                TextColumn::make('created_at')
                    ->label('Date')
                    ->date()
                    ->sortable()
                    ->visibleFrom('sm'),
            ])
            ->filters([])
            ->recordActions([])
            ->toolbarActions([])
            ->defaultSort('clock_in', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageAttendances::route('/'),
        ];
    }
}
