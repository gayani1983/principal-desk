<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterClubResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterClubResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditMasterClub extends EditRecord
{
    protected static string $resource = MasterClubResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete club')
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
