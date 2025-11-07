<?php

namespace App\Filament\Admin\Clusters\Competition\Resources\CompetitionParticipationResource\Pages;

use App\Filament\Admin\Clusters\Competition\Resources\CompetitionParticipationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCompetitionParticipations extends ListRecords
{
    protected static string $resource = CompetitionParticipationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
