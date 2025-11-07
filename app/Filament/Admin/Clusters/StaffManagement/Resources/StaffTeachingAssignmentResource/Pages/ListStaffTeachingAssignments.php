<?php

namespace App\Filament\Admin\Clusters\StaffManagement\Resources\StaffTeachingAssignmentResource\Pages;

use App\Filament\Admin\Clusters\StaffManagement\Resources\StaffTeachingAssignmentResource;
use Filament\Resources\Pages\ListRecords;

class ListStaffTeachingAssignments extends ListRecords
{
    protected static string $resource = StaffTeachingAssignmentResource::class;

    protected ?string $heading = 'Teaching Assignments';
}
