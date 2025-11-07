<?php

namespace App\Filament\Admin\Clusters\Library\Resources\LibraryStaffAssignmentResource\Pages;

use App\Filament\Admin\Clusters\Library\Resources\LibraryStaffAssignmentResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLibraryStaffAssignment extends EditRecord
{
    protected static string $resource = LibraryStaffAssignmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete staff assignment')
                ->modalDescription('This will remove the staff assignment from the library module.')
                ->color('danger'),
        ];
    }
}
