<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminTimetableResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminTimetableResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewAdminTimetable extends ViewRecord
{
    protected static string $resource = AdminTimetableResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
