<?php

namespace App\Filament\Admin\Clusters\Attendance;

use App\Filament\Admin\Clusters\BaseCluster;

class Attendance extends BaseCluster
{
    protected static ?string $navigationLabel = 'Attendance';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-calendar';

    protected static ?int $navigationSort = 80;
}
