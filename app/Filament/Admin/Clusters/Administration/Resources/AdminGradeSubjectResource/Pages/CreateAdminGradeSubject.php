<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminGradeSubjectResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminGradeSubjectResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateAdminGradeSubject extends CreateRecord
{
    protected static string $resource = AdminGradeSubjectResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
