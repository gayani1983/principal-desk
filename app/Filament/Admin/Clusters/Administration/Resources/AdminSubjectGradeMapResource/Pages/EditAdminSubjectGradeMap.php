<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminSubjectGradeMapResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminSubjectGradeMapResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAdminSubjectGradeMap extends EditRecord
{
    protected static string $resource = AdminSubjectGradeMapResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\DeleteAction::make()];
    }
}
