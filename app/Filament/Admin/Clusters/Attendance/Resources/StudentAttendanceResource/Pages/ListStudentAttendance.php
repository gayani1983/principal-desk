<?php

namespace App\Filament\Admin\Clusters\Attendance\Resources\StudentAttendanceResource\Pages;

use App\Filament\Admin\Clusters\Attendance\Resources\StudentAttendanceResource;
use Filament\Resources\Pages\ListRecords;

class ListStudentAttendance extends ListRecords
{
    protected static string $resource = StudentAttendanceResource::class;

    protected ?string $heading = 'Student Attendance';

    protected function getDefaultTableSortColumn(): ?string
    {
        return 'attendance_date';
    }

    protected function getDefaultTableSortDirection(): ?string
    {
        return 'desc';
    }
}
