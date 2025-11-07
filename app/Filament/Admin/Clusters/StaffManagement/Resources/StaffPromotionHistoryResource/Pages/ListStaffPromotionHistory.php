<?php

namespace App\Filament\Admin\Clusters\StaffManagement\Resources\StaffPromotionHistoryResource\Pages;

use App\Filament\Admin\Clusters\StaffManagement\Resources\StaffPromotionHistoryResource;
use Filament\Resources\Pages\ListRecords;

class ListStaffPromotionHistory extends ListRecords
{
    protected static string $resource = StaffPromotionHistoryResource::class;

    protected ?string $heading = 'Promotion History';
}
