<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterGradeResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterGradeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMasterGrades extends ListRecords
{
    protected static string $resource = MasterGradeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
