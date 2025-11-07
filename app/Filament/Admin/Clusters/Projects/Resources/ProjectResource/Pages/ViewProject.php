<?php

namespace App\Filament\Admin\Clusters\Projects\Resources\ProjectResource\Pages;

use App\Filament\Admin\Clusters\Projects\Resources\ProjectResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewProject extends ViewRecord
{
    protected static string $resource = ProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete project')
                ->modalDescription('This will soft-delete the project record.')
                ->color('danger'),
        ];
    }
}
