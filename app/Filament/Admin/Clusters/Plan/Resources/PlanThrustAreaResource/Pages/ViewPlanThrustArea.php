<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanThrustAreaResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanThrustAreaResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewPlanThrustArea extends ViewRecord
{
    protected static string $resource = PlanThrustAreaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete thrust area')
                ->modalDescription('This will soft-delete the record.')
                ->color('danger'),
        ];
    }
}
