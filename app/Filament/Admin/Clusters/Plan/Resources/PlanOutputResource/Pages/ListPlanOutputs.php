<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanOutputResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanOutputResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPlanOutputs extends ListRecords
{
    protected static string $resource = PlanOutputResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
