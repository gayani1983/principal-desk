<?php

namespace App\Filament\Admin\Clusters\StaffManagement;

use App\Filament\Admin\Clusters\BaseCluster;

class StaffManagement extends BaseCluster
{
    protected static ?string $navigationLabel = 'Staff Management';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-user-group';

    protected static ?int $navigationSort = 90;
}
