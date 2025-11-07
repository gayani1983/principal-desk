<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterSubsectionResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterSubsectionResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewMasterSubsection extends ViewRecord
{
    protected static string $resource = MasterSubsectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
