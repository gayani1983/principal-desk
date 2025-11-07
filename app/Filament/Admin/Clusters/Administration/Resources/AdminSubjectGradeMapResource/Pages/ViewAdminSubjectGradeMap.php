<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminSubjectGradeMapResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminSubjectGradeMapResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewAdminSubjectGradeMap extends ViewRecord
{
    protected static string $resource = AdminSubjectGradeMapResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\EditAction::make(), Actions\DeleteAction::make()];
    }
}
