<?php

namespace App\Filament\Admin\Clusters\Inventory\Resources\InventoryStockLevelResource\Pages;

use App\Filament\Admin\Clusters\Inventory\Resources\InventoryStockLevelResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInventoryStockLevel extends EditRecord
{
    protected static string $resource = InventoryStockLevelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
