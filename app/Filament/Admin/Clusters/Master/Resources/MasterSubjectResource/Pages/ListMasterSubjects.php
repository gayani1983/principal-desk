<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterSubjectResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterSubjectResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMasterSubjects extends ListRecords
{
    protected static string $resource = MasterSubjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
