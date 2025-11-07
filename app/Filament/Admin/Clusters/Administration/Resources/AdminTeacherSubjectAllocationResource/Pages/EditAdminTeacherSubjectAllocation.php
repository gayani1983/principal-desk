<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminTeacherSubjectAllocationResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminTeacherSubjectAllocationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAdminTeacherSubjectAllocation extends EditRecord
{
    protected static string $resource = AdminTeacherSubjectAllocationResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\DeleteAction::make()];
    }
}
