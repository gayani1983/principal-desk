<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminTimetableResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminTimetableResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAdminTimetable extends EditRecord
{
    protected static string $resource = AdminTimetableResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
