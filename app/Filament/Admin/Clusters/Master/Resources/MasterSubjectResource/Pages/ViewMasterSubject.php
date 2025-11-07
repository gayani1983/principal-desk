<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterSubjectResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterSubjectResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewMasterSubject extends ViewRecord
{
    protected static string $resource = MasterSubjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
