<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanActivityResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanActivityResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewPlanActivity extends ViewRecord
{
    protected static string $resource = PlanActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete activity')
                ->modalDescription('This will soft-delete the record.')
                ->color('danger'),
        ];
    }
}
