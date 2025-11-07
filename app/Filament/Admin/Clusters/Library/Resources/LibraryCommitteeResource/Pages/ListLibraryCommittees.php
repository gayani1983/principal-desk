<?php

namespace App\Filament\Admin\Clusters\Library\Resources\LibraryCommitteeResource\Pages;

use App\Filament\Admin\Clusters\Library\Resources\LibraryCommitteeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLibraryCommittees extends ListRecords
{
    protected static string $resource = LibraryCommitteeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
