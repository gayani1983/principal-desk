<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminStaffAssignmentResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminStaffAssignmentResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditAdminStaffAssignment extends EditRecord
{
    protected static string $resource = AdminStaffAssignmentResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
