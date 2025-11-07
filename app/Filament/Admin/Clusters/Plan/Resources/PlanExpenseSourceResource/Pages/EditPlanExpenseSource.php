<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanExpenseSourceResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanExpenseSourceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditPlanExpenseSource extends EditRecord
{
    protected static string $resource = PlanExpenseSourceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete expense source')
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
