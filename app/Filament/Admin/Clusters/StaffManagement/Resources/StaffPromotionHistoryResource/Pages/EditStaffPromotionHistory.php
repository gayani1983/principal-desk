<?php

namespace App\Filament\Admin\Clusters\StaffManagement\Resources\StaffPromotionHistoryResource\Pages;

use App\Filament\Admin\Clusters\StaffManagement\Resources\StaffPromotionHistoryResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditStaffPromotionHistory extends EditRecord
{
    protected static string $resource = StaffPromotionHistoryResource::class;

    protected ?string $heading = 'Edit Promotion Record';

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
