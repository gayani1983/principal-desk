<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanComponentResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanComponentResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewPlanComponent extends ViewRecord
{
    protected static string $resource = PlanComponentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete component')
                ->modalDescription('This will soft-delete the record.')
                ->color('danger'),
        ];
    }
}
