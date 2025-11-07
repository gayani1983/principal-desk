<?php

namespace App\Filament\Admin\Clusters\Library\Resources\LibraryFineResource\Pages;

use App\Filament\Admin\Clusters\Library\Resources\LibraryFineResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLibraryFines extends ListRecords
{
    protected static string $resource = LibraryFineResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
