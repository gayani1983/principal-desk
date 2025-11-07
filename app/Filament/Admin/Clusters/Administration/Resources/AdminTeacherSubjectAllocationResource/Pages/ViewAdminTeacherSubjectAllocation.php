<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminTeacherSubjectAllocationResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminTeacherSubjectAllocationResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewAdminTeacherSubjectAllocation extends ViewRecord
{
    protected static string $resource = AdminTeacherSubjectAllocationResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\EditAction::make(), Actions\DeleteAction::make()];
    }
}
