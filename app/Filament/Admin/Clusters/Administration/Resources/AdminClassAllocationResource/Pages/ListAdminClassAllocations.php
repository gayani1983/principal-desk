<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminClassAllocationResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminClassAllocationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAdminClassAllocations extends ListRecords
{
    protected static string $resource = AdminClassAllocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
