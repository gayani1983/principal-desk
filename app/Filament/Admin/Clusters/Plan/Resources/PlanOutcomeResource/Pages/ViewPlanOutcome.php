<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanOutcomeResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanOutcomeResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewPlanOutcome extends ViewRecord
{
    protected static string $resource = PlanOutcomeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete outcome')
                ->modalDescription('This will soft-delete the record.')
                ->color('danger'),
        ];
    }
}
