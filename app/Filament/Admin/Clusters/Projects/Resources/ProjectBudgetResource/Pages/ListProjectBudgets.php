<?php

namespace App\Filament\Admin\Clusters\Projects\Resources\ProjectBudgetResource\Pages;

use App\Filament\Admin\Clusters\Projects\Resources\ProjectBudgetResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListProjectBudgets extends ListRecords
{
    protected static string $resource = ProjectBudgetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
