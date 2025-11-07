<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanIncomeSourceResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanIncomeSourceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditPlanIncomeSource extends EditRecord
{
    protected static string $resource = PlanIncomeSourceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete income source')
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
