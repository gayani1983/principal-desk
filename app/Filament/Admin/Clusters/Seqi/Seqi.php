<?php

namespace App\Filament\Admin\Clusters\Seqi;

use App\Filament\Admin\Clusters\BaseCluster;

class Seqi extends BaseCluster
{
    protected static ?string $navigationLabel = 'SEQI';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?int $navigationSort = 90;
}
