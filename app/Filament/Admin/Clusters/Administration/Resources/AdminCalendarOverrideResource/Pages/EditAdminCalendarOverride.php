<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminCalendarOverrideResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminCalendarOverrideResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditAdminCalendarOverride extends EditRecord
{
    protected static string $resource = AdminCalendarOverrideResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete override')
                ->modalDescription('This will soft-delete the calendar override entry.')
                ->color('danger'),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
