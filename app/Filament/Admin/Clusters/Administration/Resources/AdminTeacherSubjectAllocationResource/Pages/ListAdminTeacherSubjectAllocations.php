<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminTeacherSubjectAllocationResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminTeacherSubjectAllocationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAdminTeacherSubjectAllocations extends ListRecords
{
    protected static string $resource = AdminTeacherSubjectAllocationResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()];
    }
}
