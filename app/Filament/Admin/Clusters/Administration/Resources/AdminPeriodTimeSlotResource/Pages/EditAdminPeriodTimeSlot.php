<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminPeriodTimeSlotResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminPeriodTimeSlotResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditAdminPeriodTimeSlot extends EditRecord
{
    protected static string $resource = AdminPeriodTimeSlotResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
