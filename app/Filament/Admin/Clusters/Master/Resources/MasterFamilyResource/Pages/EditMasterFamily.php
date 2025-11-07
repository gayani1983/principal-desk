<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterFamilyResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterFamilyResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditMasterFamily extends EditRecord
{
    protected static string $resource = MasterFamilyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete family')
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
