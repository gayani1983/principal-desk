<?php

namespace App\Filament\Admin\Clusters\Master\Resources\AdminMinistryCircularLogResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\AdminMinistryCircularLogResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewAdminMinistryCircularLog extends ViewRecord
{
    protected static string $resource = AdminMinistryCircularLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
