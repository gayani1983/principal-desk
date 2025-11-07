<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterClubResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterClubResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMasterClubs extends ListRecords
{
    protected static string $resource = MasterClubResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
