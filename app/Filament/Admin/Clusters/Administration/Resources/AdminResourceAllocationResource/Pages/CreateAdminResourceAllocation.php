<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminResourceAllocationResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminResourceAllocationResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateAdminResourceAllocation extends CreateRecord
{
    protected static string $resource = AdminResourceAllocationResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
