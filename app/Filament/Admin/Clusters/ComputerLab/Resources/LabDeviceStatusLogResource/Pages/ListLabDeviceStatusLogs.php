<?php

namespace App\Filament\Admin\Clusters\ComputerLab\Resources\LabDeviceStatusLogResource\Pages;

use App\Filament\Admin\Clusters\ComputerLab\Resources\LabDeviceStatusLogResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLabDeviceStatusLogs extends ListRecords
{
    protected static string $resource = LabDeviceStatusLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
