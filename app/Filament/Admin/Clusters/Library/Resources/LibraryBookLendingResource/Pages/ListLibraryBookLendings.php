<?php

namespace App\Filament\Admin\Clusters\Library\Resources\LibraryBookLendingResource\Pages;

use App\Filament\Admin\Clusters\Library\Resources\LibraryBookLendingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLibraryBookLendings extends ListRecords
{
    protected static string $resource = LibraryBookLendingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
