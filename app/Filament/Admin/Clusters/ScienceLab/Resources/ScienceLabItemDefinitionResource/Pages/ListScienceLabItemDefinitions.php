<?php

namespace App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabItemDefinitionResource\Pages;

use App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabItemDefinitionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListScienceLabItemDefinitions extends ListRecords
{
    protected static string $resource = ScienceLabItemDefinitionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
