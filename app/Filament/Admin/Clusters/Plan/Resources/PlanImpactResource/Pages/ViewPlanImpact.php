<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanImpactResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanImpactResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewPlanImpact extends ViewRecord
{
    protected static string $resource = PlanImpactResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete impact')
                ->modalDescription('This will soft-delete the record.')
                ->color('danger'),
        ];
    }
}
