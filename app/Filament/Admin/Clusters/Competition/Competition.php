<?php

namespace App\Filament\Admin\Clusters\Competition;

use App\Filament\Admin\Clusters\BaseCluster;

class Competition extends BaseCluster
{
    protected static ?string $navigationLabel = 'Competition';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-flag';

    protected static ?int $navigationSort = 30;
}
