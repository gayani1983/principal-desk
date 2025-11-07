<?php

namespace App\Filament\Admin\Clusters\StaffManagement\Resources\StaffTeachingAssignmentResource\Pages;

use App\Filament\Admin\Clusters\StaffManagement\Resources\StaffTeachingAssignmentResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateStaffTeachingAssignment extends CreateRecord
{
    protected static string $resource = StaffTeachingAssignmentResource::class;

    protected ?string $heading = 'Add Teaching Assignment';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
