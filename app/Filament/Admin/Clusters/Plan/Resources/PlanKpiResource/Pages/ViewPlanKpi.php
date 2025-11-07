<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanKpiResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanKpiResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewPlanKpi extends ViewRecord
{
    protected static string $resource = PlanKpiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete KPI')
                ->modalDescription('This will soft-delete the record.')
                ->color('danger'),
        ];
    }
}
