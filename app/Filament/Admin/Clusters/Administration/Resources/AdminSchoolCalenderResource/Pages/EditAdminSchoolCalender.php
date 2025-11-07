<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminSchoolCalenderResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminSchoolCalenderResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditAdminSchoolCalender extends EditRecord
{
    protected static string $resource = AdminSchoolCalenderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete event')
                ->modalDescription('This will soft-delete the school calendar event.')
                ->color('danger'),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
