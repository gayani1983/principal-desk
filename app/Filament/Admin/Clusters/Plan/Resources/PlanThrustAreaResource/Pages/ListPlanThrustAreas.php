<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanThrustAreaResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanThrustAreaResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPlanThrustAreas extends ListRecords
{
    protected static string $resource = PlanThrustAreaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
