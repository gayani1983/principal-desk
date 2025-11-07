<?php

namespace App\Filament\Admin\Clusters\Competition\Resources\CompetitionCategoryResource\Pages;

use App\Filament\Admin\Clusters\Competition\Resources\CompetitionCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCompetitionCategories extends ListRecords
{
    protected static string $resource = CompetitionCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
