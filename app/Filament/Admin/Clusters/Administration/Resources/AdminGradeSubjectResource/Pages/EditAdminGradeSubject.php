<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminGradeSubjectResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminGradeSubjectResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditAdminGradeSubject extends EditRecord
{
    protected static string $resource = AdminGradeSubjectResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
