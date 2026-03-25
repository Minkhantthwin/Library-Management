<?php

namespace App\Filament\User\Resources\Books\Pages;

use App\Filament\User\Resources\Books\BookResource;
use Filament\Resources\Pages\ManageRecords;

class ManageBooks extends ManageRecords
{
    protected static string $resource = BookResource::class;
}
