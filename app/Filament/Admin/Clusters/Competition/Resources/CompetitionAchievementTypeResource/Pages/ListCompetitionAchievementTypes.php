<?php

namespace App\Filament\Admin\Clusters\Competition\Resources\CompetitionAchievementTypeResource\Pages;

use App\Filament\Admin\Clusters\Competition\Resources\CompetitionAchievementTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCompetitionAchievementTypes extends ListRecords
{
    protected static string $resource = CompetitionAchievementTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
