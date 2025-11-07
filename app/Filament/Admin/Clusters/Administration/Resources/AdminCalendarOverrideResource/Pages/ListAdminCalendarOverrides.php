<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminCalendarOverrideResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminCalendarOverrideResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAdminCalendarOverrides extends ListRecords
{
    protected static string $resource = AdminCalendarOverrideResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
