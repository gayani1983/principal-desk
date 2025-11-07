<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterAcademicYearResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterAcademicYearResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditMasterAcademicYear extends EditRecord
{
    protected static string $resource = MasterAcademicYearResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete academic year')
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
