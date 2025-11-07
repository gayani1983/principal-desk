<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminClassSubjectResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminClassSubjectResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAdminClassSubject extends EditRecord
{
    protected static string $resource = AdminClassSubjectResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\DeleteAction::make()];
    }
}
