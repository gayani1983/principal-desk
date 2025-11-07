<?php

namespace App\Filament\Admin\Clusters\StaffManagement\Resources\StaffProfessionalQualificationResource\Pages;

use App\Filament\Admin\Clusters\StaffManagement\Resources\StaffProfessionalQualificationResource;
use Filament\Resources\Pages\ListRecords;

class ListStaffProfessionalQualifications extends ListRecords
{
    protected static string $resource = StaffProfessionalQualificationResource::class;

    protected ?string $heading = 'Professional Qualifications';
}
