<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanDataSourceResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanDataSourceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPlanDataSources extends ListRecords
{
    protected static string $resource = PlanDataSourceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
