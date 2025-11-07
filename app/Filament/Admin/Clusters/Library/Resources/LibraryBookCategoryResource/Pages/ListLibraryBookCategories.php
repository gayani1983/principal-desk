<?php

namespace App\Filament\Admin\Clusters\Library\Resources\LibraryBookCategoryResource\Pages;

use App\Filament\Admin\Clusters\Library\Resources\LibraryBookCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLibraryBookCategories extends ListRecords
{
    protected static string $resource = LibraryBookCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
