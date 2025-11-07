<?php

namespace App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabStaffAssignmentResource\Pages;

use App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabStaffAssignmentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListScienceLabStaffAssignments extends ListRecords
{
    protected static string $resource = ScienceLabStaffAssignmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
