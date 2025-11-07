<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanComponentResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanComponentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPlanComponents extends ListRecords
{
    protected static string $resource = PlanComponentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
