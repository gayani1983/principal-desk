<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanKpiResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanKpiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPlanKpis extends ListRecords
{
    protected static string $resource = PlanKpiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
