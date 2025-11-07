<?php

namespace App\Filament\Admin\Clusters\DocumentManagement\Resources\DocTagResource\Pages;

use App\Filament\Admin\Clusters\DocumentManagement\Resources\DocTagResource;
use Filament\Resources\Pages\ListRecords;

class ListDocTags extends ListRecords
{
    protected static string $resource = DocTagResource::class;
}
