<?php

namespace App\Filament\Admin\Clusters\DocumentManagement\Resources\DocTypeResource\Pages;

use App\Filament\Admin\Clusters\DocumentManagement\Resources\DocTypeResource;
use Filament\Resources\Pages\ListRecords;

class ListDocTypes extends ListRecords
{
    protected static string $resource = DocTypeResource::class;
}
