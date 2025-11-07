<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\AdminHolidayResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\AdminHolidayResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAdminHolidays extends ListRecords
{
    protected static string $resource = AdminHolidayResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
