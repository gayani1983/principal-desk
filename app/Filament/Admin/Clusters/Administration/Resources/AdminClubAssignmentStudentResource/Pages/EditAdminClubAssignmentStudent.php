<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminClubAssignmentStudentResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminClubAssignmentStudentResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditAdminClubAssignmentStudent extends EditRecord
{
    protected static string $resource = AdminClubAssignmentStudentResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
