<?php

namespace App\Filament\Admin\Clusters;

class Projects extends BaseCluster
{
    protected static ?string $navigationLabel = 'Projects';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-briefcase';

    protected static ?int $navigationSort = 30;
}
