<?php

namespace App\Filament\Resources\Borrows\Tables;

use App\Models\Borrow;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BorrowsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('User')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('book.title')
                    ->label('Book')
                    ->searchable()
                    ->sortable()
                    ->limit(30),
                TextColumn::make('borrowed_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('due_date')
                    ->date()
                    ->sortable()
                    ->color(fn (Borrow $record): string => $record->status === 'borrowed' && $record->due_date->isPast() ? 'danger' : 'gray'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'borrowed' => 'warning',
                        'returned' => 'success',
                        'overdue' => 'danger',
                    }),
                TextColumn::make('returned_at')
                    ->dateTime()
                    ->sortable()
                    ->placeholder('\u2014')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'borrowed' => 'Borrowed',
                        'returned' => 'Returned',
                        'overdue' => 'Overdue',
                    ]),
                SelectFilter::make('user_id')
                    ->label('User')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('book_id')
                    ->label('Book')
                    ->relationship('book', 'title')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                Action::make('return')
                    ->label('Return')
                    ->icon(Heroicon::OutlinedArrowUturnLeft)
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Return Book')
                    ->modalDescription(fn (Borrow $record): string => "Return \"{$record->book->title}\" borrowed by {$record->user->name}?")
                    ->visible(fn (Borrow $record): bool => $record->status !== 'returned')
                    ->action(function (Borrow $record): void {
                        $record->update([
                            'returned_at' => now(),
                            'status' => 'returned',
                        ]);

                        $record->book->increment('available_copies');

                        Notification::make()
                            ->title('Book returned')
                            ->body("\"{$record->book->title}\" has been returned.")
                            ->success()
                            ->send();
                    }),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('borrowed_at', 'desc');
    }
}
