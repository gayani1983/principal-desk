<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminClassAllocationResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminClassAllocationResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateAdminClassAllocation extends CreateRecord
{
    protected static string $resource = AdminClassAllocationResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
