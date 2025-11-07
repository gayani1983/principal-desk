<?php

namespace App\Filament\Admin\Clusters\Library\Resources\LibraryMemberResource\Pages;

use App\Filament\Admin\Clusters\Library\Resources\LibraryMemberResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLibraryMembers extends ListRecords
{
    protected static string $resource = LibraryMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
