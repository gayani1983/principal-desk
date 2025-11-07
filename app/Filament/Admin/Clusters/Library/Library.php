<?php

namespace App\Filament\Admin\Clusters\Library;

use App\Filament\Admin\Clusters\BaseCluster;

class Library extends BaseCluster
{
    protected static ?string $navigationLabel = 'Library';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-book-open';

    protected static ?int $navigationSort = 40;
}
