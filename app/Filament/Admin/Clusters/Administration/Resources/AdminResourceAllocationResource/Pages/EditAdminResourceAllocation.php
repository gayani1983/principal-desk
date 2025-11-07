<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminResourceAllocationResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminResourceAllocationResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditAdminResourceAllocation extends EditRecord
{
    protected static string $resource = AdminResourceAllocationResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
