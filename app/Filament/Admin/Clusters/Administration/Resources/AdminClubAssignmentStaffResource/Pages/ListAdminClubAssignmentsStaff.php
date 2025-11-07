<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminClubAssignmentStaffResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminClubAssignmentStaffResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAdminClubAssignmentsStaff extends ListRecords
{
    protected static string $resource = AdminClubAssignmentStaffResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
