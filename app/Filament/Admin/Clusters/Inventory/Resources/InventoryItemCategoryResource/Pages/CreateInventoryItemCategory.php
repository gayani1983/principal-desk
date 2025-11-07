<?php

namespace App\Filament\Admin\Clusters\Inventory\Resources\InventoryItemCategoryResource\Pages;

use App\Filament\Admin\Clusters\Inventory\Resources\InventoryItemCategoryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateInventoryItemCategory extends CreateRecord
{
    protected static string $resource = InventoryItemCategoryResource::class;
}
