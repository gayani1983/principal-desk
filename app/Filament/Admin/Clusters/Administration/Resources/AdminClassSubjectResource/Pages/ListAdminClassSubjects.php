<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminClassSubjectResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminClassSubjectResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAdminClassSubjects extends ListRecords
{
    protected static string $resource = AdminClassSubjectResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()];
    }
}
