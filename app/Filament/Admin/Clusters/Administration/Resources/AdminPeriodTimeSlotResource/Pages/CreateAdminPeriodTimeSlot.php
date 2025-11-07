<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminPeriodTimeSlotResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminPeriodTimeSlotResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateAdminPeriodTimeSlot extends CreateRecord
{
    protected static string $resource = AdminPeriodTimeSlotResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
