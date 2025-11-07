<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterSubsectionResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterSubsectionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditMasterSubsection extends EditRecord
{
    protected static string $resource = MasterSubsectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete subsection')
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
