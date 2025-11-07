<?php

namespace App\Filament\Admin\Clusters\Attendance\Resources\StudentAttendanceResource\Pages;

use App\Filament\Admin\Clusters\Attendance\Resources\StudentAttendanceResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateStudentAttendance extends CreateRecord
{
    protected static string $resource = StudentAttendanceResource::class;

    protected ?string $heading = 'Create Student Attendance';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
