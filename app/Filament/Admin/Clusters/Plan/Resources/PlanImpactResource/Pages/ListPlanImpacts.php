<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanImpactResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanImpactResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPlanImpacts extends ListRecords
{
    protected static string $resource = PlanImpactResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
