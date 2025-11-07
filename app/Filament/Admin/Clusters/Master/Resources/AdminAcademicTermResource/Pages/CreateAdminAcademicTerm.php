<?php

namespace App\Filament\Admin\Clusters\Master\Resources\AdminAcademicTermResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\AdminAcademicTermResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateAdminAcademicTerm extends CreateRecord
{
    protected static string $resource = AdminAcademicTermResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
