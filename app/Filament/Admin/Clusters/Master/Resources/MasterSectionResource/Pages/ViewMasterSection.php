<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterSectionResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterSectionResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewMasterSection extends ViewRecord
{
    protected static string $resource = MasterSectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
