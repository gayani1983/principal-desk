<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterDepartmentResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterDepartmentResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateMasterDepartment extends CreateRecord
{
    protected static string $resource = MasterDepartmentResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
