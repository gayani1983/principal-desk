<?php

namespace App\Filament\Admin\Clusters\Projects\Resources\ProjectReportResource\Pages;

use App\Filament\Admin\Clusters\Projects\Resources\ProjectReportResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewProjectReport extends ViewRecord
{
    protected static string $resource = ProjectReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete report')
                ->modalDescription('This will soft-delete the project report.')
                ->color('danger'),
        ];
    }
}
