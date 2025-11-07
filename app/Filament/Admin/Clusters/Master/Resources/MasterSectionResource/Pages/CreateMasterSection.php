<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterSectionResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterSectionResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateMasterSection extends CreateRecord
{
    protected static string $resource = MasterSectionResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
