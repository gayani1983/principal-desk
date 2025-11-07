<?php

namespace App\Filament\Admin\Clusters\StudentWelfare;

use App\Filament\Admin\Clusters\BaseCluster;

class StudentWelfare extends BaseCluster
{
    protected static ?string $navigationLabel = 'Student Welfare';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-heart';

    protected static ?int $navigationSort = 70;
}
