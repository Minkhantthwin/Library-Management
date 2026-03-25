<?php

namespace App\Filament\User\Resources\Attendances\Pages;

use App\Filament\User\Resources\Attendances\AttendanceResource;
use Filament\Resources\Pages\ManageRecords;

class ManageAttendances extends ManageRecords
{
    protected static string $resource = AttendanceResource::class;
}
