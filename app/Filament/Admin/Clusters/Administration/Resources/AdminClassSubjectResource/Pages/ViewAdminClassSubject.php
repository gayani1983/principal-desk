<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminClassSubjectResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminClassSubjectResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewAdminClassSubject extends ViewRecord
{
    protected static string $resource = AdminClassSubjectResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\EditAction::make(), Actions\DeleteAction::make()];
    }
}
