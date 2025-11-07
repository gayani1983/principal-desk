<?php

namespace App\Filament\Admin\Clusters\Inventory\Resources\InventoryItemMasterResource\Pages;

use App\Filament\Admin\Clusters\Inventory\Resources\InventoryItemMasterResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInventoryItemMaster extends EditRecord
{
    protected static string $resource = InventoryItemMasterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
