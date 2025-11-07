<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterSchoolResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterSchoolResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMasterSchools extends ListRecords
{
    protected static string $resource = MasterSchoolResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
