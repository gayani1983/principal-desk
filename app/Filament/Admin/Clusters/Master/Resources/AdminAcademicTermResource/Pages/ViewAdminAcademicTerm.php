<?php

namespace App\Filament\Admin\Clusters\Master\Resources\AdminAcademicTermResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\AdminAcademicTermResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewAdminAcademicTerm extends ViewRecord
{
    protected static string $resource = AdminAcademicTermResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
