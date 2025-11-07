<?php

namespace App\Filament\Admin\Clusters\Projects\Resources\ProjectMemberResource\Pages;

use App\Filament\Admin\Clusters\Projects\Resources\ProjectMemberResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewProjectMember extends ViewRecord
{
    protected static string $resource = ProjectMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Remove project member')
                ->modalDescription('This will soft-delete the assignment.')
                ->color('danger'),
        ];
    }
}
