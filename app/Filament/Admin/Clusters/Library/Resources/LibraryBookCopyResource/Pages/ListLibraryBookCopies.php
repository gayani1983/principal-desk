<?php

namespace App\Filament\Admin\Clusters\Library\Resources\LibraryBookCopyResource\Pages;

use App\Filament\Admin\Clusters\Library\Resources\LibraryBookCopyResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLibraryBookCopies extends ListRecords
{
    protected static string $resource = LibraryBookCopyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
