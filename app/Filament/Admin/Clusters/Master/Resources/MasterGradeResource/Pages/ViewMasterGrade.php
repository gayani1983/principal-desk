<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterGradeResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterGradeResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewMasterGrade extends ViewRecord
{
    protected static string $resource = MasterGradeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
