<?php

namespace App\Filament\Admin\Clusters\Reports;

use App\Filament\Admin\Clusters\BaseCluster;

class Reports extends BaseCluster
{
    protected static ?string $navigationLabel = 'Reports';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?int $navigationSort = 40;
}
