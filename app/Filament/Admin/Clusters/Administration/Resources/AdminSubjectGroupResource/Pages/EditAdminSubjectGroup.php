<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminSubjectGroupResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminSubjectGroupResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditAdminSubjectGroup extends EditRecord
{
    protected static string $resource = AdminSubjectGroupResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
