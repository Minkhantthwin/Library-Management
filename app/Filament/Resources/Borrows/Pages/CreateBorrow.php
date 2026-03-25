<?php

namespace App\Filament\Resources\Borrows\Pages;

use App\Filament\Resources\Borrows\BorrowResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBorrow extends CreateRecord
{
    protected static string $resource = BorrowResource::class;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['borrowed_at'] = now();
        $data['status'] = 'borrowed';

        return $data;
    }

    protected function afterCreate(): void
    {
        $this->record->book->decrement('available_copies');
    }
}
