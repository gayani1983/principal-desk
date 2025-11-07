<?php

namespace App\Filament\Admin\Clusters;

class Master extends BaseCluster
{
    protected static ?string $navigationLabel = 'Master';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-squares-2x2';

    protected static ?int $navigationSort = 10;  // Below Administration (which should be 10)
}
