<?php

namespace App\Filament\Admin\Clusters\Inventory\Resources\InventoryBoardOfSurveyResource\Pages;

use App\Filament\Admin\Clusters\Inventory\Resources\InventoryBoardOfSurveyResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInventoryBoardOfSurvey extends EditRecord
{
    protected static string $resource = InventoryBoardOfSurveyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
