<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterStaffResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterStaffResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMasterStaff extends ListRecords
{
    protected static string $resource = MasterStaffResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
