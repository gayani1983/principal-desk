<?php

namespace App\Filament\Admin\Clusters\StaffManagement\Resources\StaffTeachingAssignmentResource\Pages;

use App\Filament\Admin\Clusters\StaffManagement\Resources\StaffTeachingAssignmentResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditStaffTeachingAssignment extends EditRecord
{
    protected static string $resource = StaffTeachingAssignmentResource::class;

    protected ?string $heading = 'Edit Teaching Assignment';

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
