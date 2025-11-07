<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterSubsectionResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterSubsectionResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateMasterSubsection extends CreateRecord
{
    protected static string $resource = MasterSubsectionResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
