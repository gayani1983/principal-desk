<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterCalendarDayMuslimResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterCalendarDayMuslimResource;
use Filament\Resources\Pages\ListRecords;

class ListMasterCalendarDayMuslim extends ListRecords
{
    protected static string $resource = MasterCalendarDayMuslimResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
