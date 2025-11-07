<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterSectionResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterSectionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMasterSections extends ListRecords
{
    protected static string $resource = MasterSectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
