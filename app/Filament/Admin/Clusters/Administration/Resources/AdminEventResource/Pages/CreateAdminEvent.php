<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminEventResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminEventResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateAdminEvent extends CreateRecord
{
    protected static string $resource = AdminEventResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
