<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanOutcomeResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanOutcomeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditPlanOutcome extends EditRecord
{
    protected static string $resource = PlanOutcomeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete outcome')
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
