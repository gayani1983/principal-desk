<?php

namespace App\Filament\Admin\Clusters\Competition\Resources\CompetitionEventResource\Pages;

use App\Filament\Admin\Clusters\Competition\Resources\CompetitionEventResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCompetitionEvents extends ListRecords
{
    protected static string $resource = CompetitionEventResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
