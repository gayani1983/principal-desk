<?php

namespace App\Filament\Admin\Clusters\Attendance\Resources\StaffAttendanceResource\Pages;

use App\Filament\Admin\Clusters\Attendance\Resources\StaffAttendanceResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditStaffAttendance extends EditRecord
{
    protected static string $resource = StaffAttendanceResource::class;

    protected ?string $heading = 'Edit Staff Attendance';

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
