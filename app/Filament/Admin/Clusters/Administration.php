<?php

namespace App\Filament\Admin\Clusters;

class Administration extends BaseCluster
{
    protected static ?string $navigationLabel = 'Administration';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-squares-2x2';

    protected static ?int $navigationSort = 20;  // Below Master
}
