<?php

namespace App\Filament\Admin\Clusters\Inventory;

use App\Filament\Admin\Clusters\BaseCluster;

class Inventory extends BaseCluster
{
    protected static ?string $navigationLabel = 'Inventory';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-archive-box';

    protected static ?int $navigationSort = 85;
}
