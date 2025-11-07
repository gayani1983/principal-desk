<?php

namespace App\Filament\Admin\Clusters\ComputerLab\Resources\LabDeviceResource\Pages;

use App\Filament\Admin\Clusters\ComputerLab\Resources\LabDeviceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLabDevices extends ListRecords
{
    protected static string $resource = LabDeviceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
