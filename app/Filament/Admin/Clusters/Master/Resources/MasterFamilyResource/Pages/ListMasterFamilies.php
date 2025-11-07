<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterFamilyResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterFamilyResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMasterFamilies extends ListRecords
{
    protected static string $resource = MasterFamilyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
