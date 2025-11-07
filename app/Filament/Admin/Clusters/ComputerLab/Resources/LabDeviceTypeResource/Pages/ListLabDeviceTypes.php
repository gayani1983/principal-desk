<?php

namespace App\Filament\Admin\Clusters\ComputerLab\Resources\LabDeviceTypeResource\Pages;

use App\Filament\Admin\Clusters\ComputerLab\Resources\LabDeviceTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLabDeviceTypes extends ListRecords
{
    protected static string $resource = LabDeviceTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
