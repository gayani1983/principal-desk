<?php

namespace App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabStaffAssignmentResource\Pages;

use App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabStaffAssignmentResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditScienceLabStaffAssignment extends EditRecord
{
    protected static string $resource = ScienceLabStaffAssignmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete staff assignment')
                ->modalDescription('This will soft-delete the lab staff assignment.')
                ->color('danger'),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
