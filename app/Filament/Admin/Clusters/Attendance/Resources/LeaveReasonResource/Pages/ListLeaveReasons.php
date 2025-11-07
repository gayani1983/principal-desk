<?php

namespace App\Filament\Admin\Clusters\Attendance\Resources\LeaveReasonResource\Pages;

use App\Filament\Admin\Clusters\Attendance\Resources\LeaveReasonResource;
use Filament\Resources\Pages\ListRecords;

class ListLeaveReasons extends ListRecords
{
    protected static string $resource = LeaveReasonResource::class;

    protected ?string $heading = 'Leave Reasons';
}
