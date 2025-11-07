<?php

namespace App\Filament\Admin\Clusters\Attendance\Resources\LeaveTypeResource\Pages;

use App\Filament\Admin\Clusters\Attendance\Resources\LeaveTypeResource;
use Filament\Resources\Pages\ListRecords;

class ListLeaveTypes extends ListRecords
{
    protected static string $resource = LeaveTypeResource::class;

    protected ?string $heading = 'Leave Types';
}
