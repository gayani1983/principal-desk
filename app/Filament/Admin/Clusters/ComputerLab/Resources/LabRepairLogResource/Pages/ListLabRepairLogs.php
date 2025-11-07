<?php

namespace App\Filament\Admin\Clusters\ComputerLab\Resources\LabRepairLogResource\Pages;

use App\Filament\Admin\Clusters\ComputerLab\Resources\LabRepairLogResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLabRepairLogs extends ListRecords
{
    protected static string $resource = LabRepairLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
