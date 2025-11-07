<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\AdminMinistryCircularLogResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\AdminMinistryCircularLogResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAdminMinistryCircularLogs extends ListRecords
{
    protected static string $resource = AdminMinistryCircularLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
