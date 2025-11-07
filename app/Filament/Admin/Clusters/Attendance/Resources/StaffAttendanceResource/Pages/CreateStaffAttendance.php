<?php

namespace App\Filament\Admin\Clusters\Attendance\Resources\StaffAttendanceResource\Pages;

use App\Filament\Admin\Clusters\Attendance\Resources\StaffAttendanceResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateStaffAttendance extends CreateRecord
{
    protected static string $resource = StaffAttendanceResource::class;

    protected ?string $heading = 'Create Staff Attendance';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
