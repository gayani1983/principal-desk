<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminEventParticipantResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminEventParticipantResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewAdminEventParticipant extends ViewRecord
{
    protected static string $resource = AdminEventParticipantResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\EditAction::make(), Actions\DeleteAction::make()];
    }
}
