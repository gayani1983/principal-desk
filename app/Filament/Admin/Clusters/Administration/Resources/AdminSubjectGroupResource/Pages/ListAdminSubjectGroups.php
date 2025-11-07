<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminSubjectGroupResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminSubjectGroupResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAdminSubjectGroups extends ListRecords
{
    protected static string $resource = AdminSubjectGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
