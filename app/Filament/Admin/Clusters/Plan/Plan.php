<?php

namespace App\Filament\Admin\Clusters\Plan;

use App\Filament\Admin\Clusters\BaseCluster;

class Plan extends BaseCluster
{
    protected static ?string $navigationLabel = 'Plan';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-map';

    protected static ?int $navigationSort = 20;
}
