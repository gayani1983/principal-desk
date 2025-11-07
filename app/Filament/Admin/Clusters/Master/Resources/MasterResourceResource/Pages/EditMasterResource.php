<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterResourceResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterResourceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditMasterResource extends EditRecord
{
    protected static string $resource = MasterResourceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete resource')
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
