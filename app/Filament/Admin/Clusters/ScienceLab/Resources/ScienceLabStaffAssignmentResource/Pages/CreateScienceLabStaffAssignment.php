<?php

namespace App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabStaffAssignmentResource\Pages;

use App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabStaffAssignmentResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateScienceLabStaffAssignment extends CreateRecord
{
    protected static string $resource = ScienceLabStaffAssignmentResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
