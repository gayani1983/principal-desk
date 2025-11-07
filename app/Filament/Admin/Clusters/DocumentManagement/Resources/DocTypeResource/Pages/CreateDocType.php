<?php

namespace App\Filament\Admin\Clusters\DocumentManagement\Resources\DocTypeResource\Pages;

use App\Filament\Admin\Clusters\DocumentManagement\Resources\DocTypeResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDocType extends CreateRecord
{
    protected static string $resource = DocTypeResource::class;
}
