<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanExpenseSourceResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanExpenseSourceResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewPlanExpenseSource extends ViewRecord
{
    protected static string $resource = PlanExpenseSourceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete expense source')
                ->modalDescription('This will soft-delete the record.')
                ->color('danger'),
        ];
    }
}
