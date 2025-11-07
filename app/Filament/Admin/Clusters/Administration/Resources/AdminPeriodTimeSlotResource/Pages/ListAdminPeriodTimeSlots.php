<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminPeriodTimeSlotResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminPeriodTimeSlotResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAdminPeriodTimeSlots extends ListRecords
{
    protected static string $resource = AdminPeriodTimeSlotResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
