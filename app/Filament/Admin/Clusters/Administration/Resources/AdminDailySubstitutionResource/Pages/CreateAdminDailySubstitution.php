<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminDailySubstitutionResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminDailySubstitutionResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateAdminDailySubstitution extends CreateRecord
{
    protected static string $resource = AdminDailySubstitutionResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
