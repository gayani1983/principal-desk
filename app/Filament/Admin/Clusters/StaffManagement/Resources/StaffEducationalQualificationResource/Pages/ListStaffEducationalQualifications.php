<?php

namespace App\Filament\Admin\Clusters\StaffManagement\Resources\StaffEducationalQualificationResource\Pages;

use App\Filament\Admin\Clusters\StaffManagement\Resources\StaffEducationalQualificationResource;
use Filament\Resources\Pages\ListRecords;

class ListStaffEducationalQualifications extends ListRecords
{
    protected static string $resource = StaffEducationalQualificationResource::class;

    protected ?string $heading = 'Educational Qualifications';
}
