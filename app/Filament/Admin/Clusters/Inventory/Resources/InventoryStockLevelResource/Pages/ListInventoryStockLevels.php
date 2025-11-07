<?php

namespace App\Filament\Admin\Clusters\Inventory\Resources\InventoryStockLevelResource\Pages;

use App\Filament\Admin\Clusters\Inventory\Resources\InventoryStockLevelResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInventoryStockLevels extends ListRecords
{
    protected static string $resource = InventoryStockLevelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
