<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminClubAssignmentStudentResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminClubAssignmentStudentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAdminClubAssignmentsStudents extends ListRecords
{
    protected static string $resource = AdminClubAssignmentStudentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
