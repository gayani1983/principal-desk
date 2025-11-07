<?php

namespace App\Filament\Admin\Clusters\Competition\Resources\CompetitionResource\Pages;

use App\Filament\Admin\Clusters\Competition\Resources\CompetitionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCompetition extends EditRecord
{
    protected static string $resource = CompetitionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete competition')
                ->modalDescription('This will remove the competition and all nested events and participations.')
                ->color('danger'),
        ];
    }
}
