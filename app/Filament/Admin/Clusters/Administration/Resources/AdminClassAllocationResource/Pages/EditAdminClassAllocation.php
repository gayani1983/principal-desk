<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminClassAllocationResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminClassAllocationResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditAdminClassAllocation extends EditRecord
{
    protected static string $resource = AdminClassAllocationResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
