<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterAcademicYearResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterAcademicYearResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewMasterAcademicYear extends ViewRecord
{
    protected static string $resource = MasterAcademicYearResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
