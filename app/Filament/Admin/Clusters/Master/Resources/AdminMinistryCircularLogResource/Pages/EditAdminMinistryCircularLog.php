<?php

namespace App\Filament\Admin\Clusters\Master\Resources\AdminMinistryCircularLogResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\AdminMinistryCircularLogResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditAdminMinistryCircularLog extends EditRecord
{
    protected static string $resource = AdminMinistryCircularLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete circular')
                ->modalDescription('This will soft-delete the circular log entry.')
                ->color('danger'),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
