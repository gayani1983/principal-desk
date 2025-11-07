<?php

namespace App\Filament\Admin\Clusters\Master\Resources\AdminAcademicTermResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\AdminAcademicTermResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAdminAcademicTerms extends ListRecords
{
    protected static string $resource = AdminAcademicTermResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
