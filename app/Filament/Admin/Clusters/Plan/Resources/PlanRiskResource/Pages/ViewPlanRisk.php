<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanRiskResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanRiskResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewPlanRisk extends ViewRecord
{
    protected static string $resource = PlanRiskResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete risk')
                ->modalDescription('This will soft-delete the record.')
                ->color('danger'),
        ];
    }
}
