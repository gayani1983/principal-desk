<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanDataSourceResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanDataSourceResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewPlanDataSource extends ViewRecord
{
    protected static string $resource = PlanDataSourceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete data source')
                ->modalDescription('This will soft-delete the record.')
                ->color('danger'),
        ];
    }
}
