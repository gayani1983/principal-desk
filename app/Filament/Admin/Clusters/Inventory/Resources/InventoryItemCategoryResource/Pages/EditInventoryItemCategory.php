<?php

namespace App\Filament\Admin\Clusters\Inventory\Resources\InventoryItemCategoryResource\Pages;

use App\Filament\Admin\Clusters\Inventory\Resources\InventoryItemCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInventoryItemCategory extends EditRecord
{
    protected static string $resource = InventoryItemCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
