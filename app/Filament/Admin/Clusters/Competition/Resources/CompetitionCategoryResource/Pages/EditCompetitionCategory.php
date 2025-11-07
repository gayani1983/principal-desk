<?php

namespace App\Filament\Admin\Clusters\Competition\Resources\CompetitionCategoryResource\Pages;

use App\Filament\Admin\Clusters\Competition\Resources\CompetitionCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCompetitionCategory extends EditRecord
{
    protected static string $resource = CompetitionCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete competition category')
                ->modalDescription('This will remove the category and detach it from competitions.')
                ->color('danger'),
        ];
    }
}
