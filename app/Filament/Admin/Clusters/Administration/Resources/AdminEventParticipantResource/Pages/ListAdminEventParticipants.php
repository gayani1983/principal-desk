<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminEventParticipantResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminEventParticipantResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAdminEventParticipants extends ListRecords
{
    protected static string $resource = AdminEventParticipantResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()];
    }
}
