<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanRiskResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanRiskResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditPlanRisk extends EditRecord
{
    protected static string $resource = PlanRiskResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete risk')
                ->modalDescription('This will soft-delete the record.')
                ->color('danger'),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
