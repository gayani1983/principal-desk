<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterClubResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterClubResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateMasterClub extends CreateRecord
{
    protected static string $resource = MasterClubResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();
        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
