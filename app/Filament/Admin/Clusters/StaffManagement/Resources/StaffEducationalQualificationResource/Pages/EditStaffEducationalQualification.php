<?php

namespace App\Filament\Admin\Clusters\StaffManagement\Resources\StaffEducationalQualificationResource\Pages;

use App\Filament\Admin\Clusters\StaffManagement\Resources\StaffEducationalQualificationResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditStaffEducationalQualification extends EditRecord
{
    protected static string $resource = StaffEducationalQualificationResource::class;

    protected ?string $heading = 'Edit Educational Qualification';

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
