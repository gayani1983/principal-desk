<?php

namespace App\Filament\Admin\Clusters\Inventory\Resources\InventoryBoardOfSurveyResource\Pages;

use App\Filament\Admin\Clusters\Inventory\Resources\InventoryBoardOfSurveyResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInventoryBoardOfSurveys extends ListRecords
{
    protected static string $resource = InventoryBoardOfSurveyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
