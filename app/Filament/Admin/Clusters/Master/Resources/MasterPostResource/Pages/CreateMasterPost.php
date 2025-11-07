<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterPostResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterPostResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateMasterPost extends CreateRecord
{
    protected static string $resource = MasterPostResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();
        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
