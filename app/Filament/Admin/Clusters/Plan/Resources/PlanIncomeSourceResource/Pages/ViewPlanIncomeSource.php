<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanIncomeSourceResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanIncomeSourceResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewPlanIncomeSource extends ViewRecord
{
    protected static string $resource = PlanIncomeSourceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete income source')
                ->modalDescription('This will soft-delete the record.')
                ->color('danger'),
        ];
    }
}
