<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminTimetableResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminTimetableResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAdminTimetables extends ListRecords
{
    protected static string $resource = AdminTimetableResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
