<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminCalendarOverrideResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminCalendarOverrideResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateAdminCalendarOverride extends CreateRecord
{
    protected static string $resource = AdminCalendarOverrideResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
