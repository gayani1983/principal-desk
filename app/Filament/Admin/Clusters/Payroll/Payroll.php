<?php

namespace App\Filament\Admin\Clusters\Payroll;

use App\Filament\Admin\Clusters\BaseCluster;

class Payroll extends BaseCluster
{
    protected static ?string $navigationLabel = 'Payroll';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-banknotes';

    protected static ?int $navigationSort = 90;
}
