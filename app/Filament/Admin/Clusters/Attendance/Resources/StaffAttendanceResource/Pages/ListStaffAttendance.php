<?php

namespace App\Filament\Admin\Clusters\Attendance\Resources\StaffAttendanceResource\Pages;

use App\Filament\Admin\Clusters\Attendance\Resources\StaffAttendanceResource;
use Filament\Resources\Pages\ListRecords;

class ListStaffAttendance extends ListRecords
{
    protected static string $resource = StaffAttendanceResource::class;

    protected ?string $heading = 'Staff Attendance';

    protected function getDefaultTableSortColumn(): ?string
    {
        return 'attendance_date';
    }

    protected function getDefaultTableSortDirection(): ?string
    {
        return 'desc';
    }
}
