<?php

namespace App\Filament\Admin\Clusters\Inventory\Resources\InventoryTransactionResource\Pages;

use App\Filament\Admin\Clusters\Inventory\Resources\InventoryTransactionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateInventoryTransaction extends CreateRecord
{
    protected static string $resource = InventoryTransactionResource::class;
}
