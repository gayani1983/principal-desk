<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminStudentEnrollmentResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminStudentEnrollmentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAdminStudentEnrollments extends ListRecords
{
    protected static string $resource = AdminStudentEnrollmentResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()];
    }
}
