<?php

namespace App\Filament\Admin\Clusters\Inventory\Resources\InventoryTransactionResource\Pages;

use App\Filament\Admin\Clusters\Inventory\Resources\InventoryTransactionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInventoryTransaction extends EditRecord
{
    protected static string $resource = InventoryTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
