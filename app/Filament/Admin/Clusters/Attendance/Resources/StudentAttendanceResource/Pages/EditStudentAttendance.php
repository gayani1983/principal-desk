<?php

namespace App\Filament\Admin\Clusters\Attendance\Resources\StudentAttendanceResource\Pages;

use App\Filament\Admin\Clusters\Attendance\Resources\StudentAttendanceResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditStudentAttendance extends EditRecord
{
    protected static string $resource = StudentAttendanceResource::class;

    protected ?string $heading = 'Edit Student Attendance';

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
