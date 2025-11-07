<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminStaffAssignmentResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminStaffAssignmentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAdminStaffAssignments extends ListRecords
{
    protected static string $resource = AdminStaffAssignmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
