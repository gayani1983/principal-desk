<?php

namespace App\Filament\Admin\Clusters\Finance;

use App\Filament\Admin\Clusters\BaseCluster;

class Finance extends BaseCluster
{
    protected static ?string $navigationLabel = 'Finance';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-banknotes';

    protected static ?int $navigationSort = 70;
}
