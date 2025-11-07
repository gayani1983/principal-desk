<?php

namespace App\Filament\Admin\Clusters\ComputerLab\Resources\LabCommitteeResource\Pages;

use App\Filament\Admin\Clusters\ComputerLab\Resources\LabCommitteeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLabCommittee extends ListRecords
{
    protected static string $resource = LabCommitteeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
