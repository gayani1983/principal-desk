<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminGradeSubjectResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminGradeSubjectResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAdminGradeSubjects extends ListRecords
{
    protected static string $resource = AdminGradeSubjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
