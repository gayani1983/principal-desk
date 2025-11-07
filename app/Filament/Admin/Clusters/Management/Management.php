<?php

namespace App\Filament\Admin\Clusters\Management;

use App\Filament\Admin\Clusters\BaseCluster;

class Management extends BaseCluster
{
    protected static ?string $navigationLabel = 'Management';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?int $navigationSort = 1;
}
