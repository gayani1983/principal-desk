<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminStudentEnrollmentResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminStudentEnrollmentResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewAdminStudentEnrollment extends ViewRecord
{
    protected static string $resource = AdminStudentEnrollmentResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\EditAction::make(), Actions\DeleteAction::make()];
    }
}
