<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminResourceAllocationResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminResourceAllocationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAdminResourceAllocations extends ListRecords
{
    protected static string $resource = AdminResourceAllocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
