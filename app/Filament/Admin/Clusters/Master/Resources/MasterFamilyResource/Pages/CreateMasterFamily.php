<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterFamilyResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterFamilyResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateMasterFamily extends CreateRecord
{
    protected static string $resource = MasterFamilyResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();
        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
