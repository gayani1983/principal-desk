<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminClubAssignmentStudentResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminClubAssignmentStudentResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateAdminClubAssignmentStudent extends CreateRecord
{
    protected static string $resource = AdminClubAssignmentStudentResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
