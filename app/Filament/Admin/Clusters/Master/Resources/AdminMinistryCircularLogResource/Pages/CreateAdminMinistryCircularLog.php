<?php

namespace App\Filament\Admin\Clusters\Master\Resources\AdminMinistryCircularLogResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\AdminMinistryCircularLogResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateAdminMinistryCircularLog extends CreateRecord
{
    protected static string $resource = AdminMinistryCircularLogResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
