<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterPostResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterPostResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMasterPosts extends ListRecords
{
    protected static string $resource = MasterPostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
