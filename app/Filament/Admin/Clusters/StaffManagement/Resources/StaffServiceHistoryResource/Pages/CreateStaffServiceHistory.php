<?php

namespace App\Filament\Admin\Clusters\StaffManagement\Resources\StaffServiceHistoryResource\Pages;

use App\Filament\Admin\Clusters\StaffManagement\Resources\StaffServiceHistoryResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateStaffServiceHistory extends CreateRecord
{
    protected static string $resource = StaffServiceHistoryResource::class;

    protected ?string $heading = 'Add Service History Entry';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
