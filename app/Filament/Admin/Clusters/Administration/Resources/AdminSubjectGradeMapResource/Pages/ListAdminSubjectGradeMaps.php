<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminSubjectGradeMapResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminSubjectGradeMapResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAdminSubjectGradeMaps extends ListRecords
{
    protected static string $resource = AdminSubjectGradeMapResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()];
    }
}
