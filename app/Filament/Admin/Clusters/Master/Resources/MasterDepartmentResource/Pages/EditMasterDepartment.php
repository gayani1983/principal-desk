<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterDepartmentResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterDepartmentResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditMasterDepartment extends EditRecord
{
    protected static string $resource = MasterDepartmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete department')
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
