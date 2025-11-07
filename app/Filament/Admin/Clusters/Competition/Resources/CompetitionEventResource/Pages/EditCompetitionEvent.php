<?php

namespace App\Filament\Admin\Clusters\Competition\Resources\CompetitionEventResource\Pages;

use App\Filament\Admin\Clusters\Competition\Resources\CompetitionEventResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCompetitionEvent extends EditRecord
{
    protected static string $resource = CompetitionEventResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete competition event')
                ->modalDescription('This will remove the event and related participations.')
                ->color('danger'),
        ];
    }
}
