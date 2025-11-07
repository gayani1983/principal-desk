<?php

namespace App\Filament\Admin\Clusters\Attendance\Resources\LeaveApplicationResource\Pages;

use App\Filament\Admin\Clusters\Attendance\Resources\LeaveApplicationResource;
use Filament\Resources\Pages\ListRecords;

class ListLeaveApplications extends ListRecords
{
    protected static string $resource = LeaveApplicationResource::class;

    protected ?string $heading = 'Leave Applications';

    protected function getDefaultTableSortColumn(): ?string
    {
        return 'applied_date';
    }

    protected function getDefaultTableSortDirection(): ?string
    {
        return 'desc';
    }
}
