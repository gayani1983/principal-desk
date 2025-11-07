<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminClubAssignmentStaffResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminClubAssignmentStaffResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateAdminClubAssignmentStaff extends CreateRecord
{
    protected static string $resource = AdminClubAssignmentStaffResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
