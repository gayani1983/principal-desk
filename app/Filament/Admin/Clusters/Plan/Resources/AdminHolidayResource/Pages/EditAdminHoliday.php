<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\AdminHolidayResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\AdminHolidayResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditAdminHoliday extends EditRecord
{
    protected static string $resource = AdminHolidayResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete holiday')
                ->modalDescription('This will soft-delete the selected holiday record.')
                ->color('danger'),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
