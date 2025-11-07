<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterResourceResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterResourceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMasterResources extends ListRecords
{
    protected static string $resource = MasterResourceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
