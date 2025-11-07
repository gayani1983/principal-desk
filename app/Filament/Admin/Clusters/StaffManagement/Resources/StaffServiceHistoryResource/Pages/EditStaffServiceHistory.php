<?php

namespace App\Filament\Admin\Clusters\StaffManagement\Resources\StaffServiceHistoryResource\Pages;

use App\Filament\Admin\Clusters\StaffManagement\Resources\StaffServiceHistoryResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditStaffServiceHistory extends EditRecord
{
    protected static string $resource = StaffServiceHistoryResource::class;

    protected ?string $heading = 'Edit Service History Entry';

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
