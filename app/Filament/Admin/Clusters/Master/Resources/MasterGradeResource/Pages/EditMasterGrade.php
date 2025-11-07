<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterGradeResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterGradeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditMasterGrade extends EditRecord
{
    protected static string $resource = MasterGradeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete grade')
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
