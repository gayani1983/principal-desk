<?php

namespace App\Filament\Admin\Clusters\Evaluation;

use App\Filament\Admin\Clusters\BaseCluster;

class Evaluation extends BaseCluster
{
    protected static ?string $navigationLabel = 'Evaluation';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?int $navigationSort = 50;
}
