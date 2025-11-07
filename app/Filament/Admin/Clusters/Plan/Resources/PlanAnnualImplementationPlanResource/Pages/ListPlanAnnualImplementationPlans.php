<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanAnnualImplementationPlanResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanAnnualImplementationPlanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPlanAnnualImplementationPlans extends ListRecords
{
    protected static string $resource = PlanAnnualImplementationPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
