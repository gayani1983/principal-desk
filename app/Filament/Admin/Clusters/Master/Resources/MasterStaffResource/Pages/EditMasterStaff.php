<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterStaffResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterStaffResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditMasterStaff extends EditRecord
{
    protected static string $resource = MasterStaffResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete staff member')
                ->modalDescription('This will soft-delete the record.')
                ->color('danger'),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
