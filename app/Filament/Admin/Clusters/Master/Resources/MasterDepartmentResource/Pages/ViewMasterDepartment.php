<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterDepartmentResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterDepartmentResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewMasterDepartment extends ViewRecord
{
    protected static string $resource = MasterDepartmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
