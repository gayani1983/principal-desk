<?php

namespace App\Filament\Admin\Clusters\StaffManagement\Resources\StaffServiceHistoryResource\Pages;

use App\Filament\Admin\Clusters\StaffManagement\Resources\StaffServiceHistoryResource;
use Filament\Resources\Pages\ListRecords;

class ListStaffServiceHistory extends ListRecords
{
    protected static string $resource = StaffServiceHistoryResource::class;

    protected ?string $heading = 'Service History';
}
