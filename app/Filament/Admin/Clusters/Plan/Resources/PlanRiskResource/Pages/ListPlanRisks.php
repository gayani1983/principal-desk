<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanRiskResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanRiskResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPlanRisks extends ListRecords
{
    protected static string $resource = PlanRiskResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
