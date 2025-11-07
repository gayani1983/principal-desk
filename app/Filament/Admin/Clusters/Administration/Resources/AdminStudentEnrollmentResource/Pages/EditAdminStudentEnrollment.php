<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminStudentEnrollmentResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminStudentEnrollmentResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAdminStudentEnrollment extends EditRecord
{
    protected static string $resource = AdminStudentEnrollmentResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\DeleteAction::make()];
    }
}
