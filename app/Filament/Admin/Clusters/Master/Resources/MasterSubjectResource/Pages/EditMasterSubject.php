<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterSubjectResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterSubjectResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditMasterSubject extends EditRecord
{
    protected static string $resource = MasterSubjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete subject')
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
