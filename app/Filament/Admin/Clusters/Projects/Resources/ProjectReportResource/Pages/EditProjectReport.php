<?php

namespace App\Filament\Admin\Clusters\Projects\Resources\ProjectReportResource\Pages;

use App\Filament\Admin\Clusters\Projects\Resources\ProjectReportResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditProjectReport extends EditRecord
{
    protected static string $resource = ProjectReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete report')
                ->modalDescription('This will soft-delete the project report.')
                ->color('danger'),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
