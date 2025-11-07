<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminDailySubstitutionResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminDailySubstitutionResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditAdminDailySubstitution extends EditRecord
{
    protected static string $resource = AdminDailySubstitutionResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
