<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminStaffAssignmentResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminStaffAssignmentResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateAdminStaffAssignment extends CreateRecord
{
    protected static string $resource = AdminStaffAssignmentResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
