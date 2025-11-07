<?php

namespace App\Filament\Admin\Clusters\ComputerLab\Resources\LabStaffAssignmentResource\Pages;

use App\Filament\Admin\Clusters\ComputerLab\Resources\LabStaffAssignmentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLabStaffAssignments extends ListRecords
{
    protected static string $resource = LabStaffAssignmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
