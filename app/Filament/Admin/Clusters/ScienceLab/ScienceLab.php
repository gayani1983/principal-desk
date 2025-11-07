<?php

namespace App\Filament\Admin\Clusters\ScienceLab;

use App\Filament\Admin\Clusters\BaseCluster;

class ScienceLab extends BaseCluster
{
    protected static ?string $navigationLabel = 'Science Lab';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-beaker';

    protected static ?int $navigationSort = 60;
}
