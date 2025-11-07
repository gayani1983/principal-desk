<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanActivityResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanActivityResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPlanActivities extends ListRecords
{
    protected static string $resource = PlanActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
