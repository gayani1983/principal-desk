<?php

namespace App\Filament\Admin\Clusters\Competition\Resources\CompetitionAchievementTypeResource\Pages;

use App\Filament\Admin\Clusters\Competition\Resources\CompetitionAchievementTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCompetitionAchievementType extends EditRecord
{
    protected static string $resource = CompetitionAchievementTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete achievement type')
                ->modalDescription('This will remove the achievement type and orphan linked participations.')
                ->color('danger'),
        ];
    }
}
