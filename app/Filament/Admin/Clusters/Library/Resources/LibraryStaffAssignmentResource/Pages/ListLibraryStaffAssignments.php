<?php

namespace App\Filament\Admin\Clusters\Library\Resources\LibraryStaffAssignmentResource\Pages;

use App\Filament\Admin\Clusters\Library\Resources\LibraryStaffAssignmentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLibraryStaffAssignments extends ListRecords
{
    protected static string $resource = LibraryStaffAssignmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
