<?php

namespace App\Filament\Admin\Clusters\ComputerLab;

use App\Filament\Admin\Clusters\BaseCluster;

class ComputerLab extends BaseCluster
{
    protected static ?string $navigationLabel = 'Computer Lab';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-cpu-chip';

    protected static ?int $navigationSort = 50;
}
