<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterSchoolResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterSchoolResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateMasterSchool extends CreateRecord
{
    protected static string $resource = MasterSchoolResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
