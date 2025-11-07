<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanExpenseSourceResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanExpenseSourceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPlanExpenseSources extends ListRecords
{
    protected static string $resource = PlanExpenseSourceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
