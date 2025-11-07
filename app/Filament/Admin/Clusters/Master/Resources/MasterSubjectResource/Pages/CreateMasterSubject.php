<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterSubjectResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterSubjectResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateMasterSubject extends CreateRecord
{
    protected static string $resource = MasterSubjectResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
