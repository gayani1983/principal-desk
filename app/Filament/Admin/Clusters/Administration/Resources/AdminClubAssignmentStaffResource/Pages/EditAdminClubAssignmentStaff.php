<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminClubAssignmentStaffResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminClubAssignmentStaffResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditAdminClubAssignmentStaff extends EditRecord
{
    protected static string $resource = AdminClubAssignmentStaffResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
