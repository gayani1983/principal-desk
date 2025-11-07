<?php

namespace App\Filament\Admin\Clusters\StaffManagement\Resources\StaffProfessionalQualificationResource\Pages;

use App\Filament\Admin\Clusters\StaffManagement\Resources\StaffProfessionalQualificationResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateStaffProfessionalQualification extends CreateRecord
{
    protected static string $resource = StaffProfessionalQualificationResource::class;

    protected ?string $heading = 'Add Professional Qualification';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
