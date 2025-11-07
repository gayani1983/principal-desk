<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanOutputResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanOutputResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewPlanOutput extends ViewRecord
{
    protected static string $resource = PlanOutputResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete output')
                ->modalDescription('This will soft-delete the record.')
                ->color('danger'),
        ];
    }
}
