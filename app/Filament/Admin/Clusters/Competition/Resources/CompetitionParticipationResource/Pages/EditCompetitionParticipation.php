<?php

namespace App\Filament\Admin\Clusters\Competition\Resources\CompetitionParticipationResource\Pages;

use App\Filament\Admin\Clusters\Competition\Resources\CompetitionParticipationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCompetitionParticipation extends EditRecord
{
    protected static string $resource = CompetitionParticipationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete participation')
                ->modalDescription('This will remove the participation record and any linked students.')
                ->color('danger'),
        ];
    }
}
