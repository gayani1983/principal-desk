<?php

namespace App\Filament\Admin\Clusters\StaffManagement\Resources\StaffEducationalQualificationResource\Pages;

use App\Filament\Admin\Clusters\StaffManagement\Resources\StaffEducationalQualificationResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateStaffEducationalQualification extends CreateRecord
{
    protected static string $resource = StaffEducationalQualificationResource::class;

    protected ?string $heading = 'Add Educational Qualification';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
