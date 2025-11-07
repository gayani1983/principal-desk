<?php

namespace App\Filament\Admin\Clusters\StaffManagement\Resources\StaffPromotionHistoryResource\Pages;

use App\Filament\Admin\Clusters\StaffManagement\Resources\StaffPromotionHistoryResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateStaffPromotionHistory extends CreateRecord
{
    protected static string $resource = StaffPromotionHistoryResource::class;

    protected ?string $heading = 'Add Promotion Record';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
