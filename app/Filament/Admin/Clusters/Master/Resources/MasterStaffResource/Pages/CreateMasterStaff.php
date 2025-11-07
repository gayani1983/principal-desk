<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterStaffResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterStaffResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateMasterStaff extends CreateRecord
{
    protected static string $resource = MasterStaffResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
