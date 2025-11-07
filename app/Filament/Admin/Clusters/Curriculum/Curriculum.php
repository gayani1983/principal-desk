<?php

namespace App\Filament\Admin\Clusters\Curriculum;

use App\Filament\Admin\Clusters\BaseCluster;

class Curriculum extends BaseCluster
{
    protected static ?string $navigationLabel = 'Curriculum Implementation';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-book-open';

    protected static ?int $navigationSort = 60;
}
