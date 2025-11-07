<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanIncomeSourceResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanIncomeSourceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPlanIncomeSources extends ListRecords
{
    protected static string $resource = PlanIncomeSourceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
