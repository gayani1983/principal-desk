<?php

namespace App\Filament\Admin\Clusters\StaffManagement\Resources\StaffProfessionalQualificationResource\Pages;

use App\Filament\Admin\Clusters\StaffManagement\Resources\StaffProfessionalQualificationResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditStaffProfessionalQualification extends EditRecord
{
    protected static string $resource = StaffProfessionalQualificationResource::class;

    protected ?string $heading = 'Edit Professional Qualification';

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
