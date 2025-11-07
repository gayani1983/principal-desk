<?php

namespace App\Filament\Admin\Clusters\Master\Resources\AdminAcademicTermResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\AdminAcademicTermResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditAdminAcademicTerm extends EditRecord
{
    protected static string $resource = AdminAcademicTermResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete term')
                ->modalDescription('This will soft-delete the selected term phase.')
                ->color('danger'),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
