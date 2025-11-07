<?php

namespace App\Filament\Admin\Clusters\DocumentManagement;

use App\Filament\Admin\Clusters\BaseCluster;

class DocumentManagement extends BaseCluster
{
    protected static ?string $navigationLabel = 'Document Management';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-archive-box';

    protected static ?int $navigationSort = 80;
}
