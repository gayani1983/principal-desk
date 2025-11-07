<?php

namespace App\Filament\Admin\Clusters\Projects\Resources\ProjectBudgetResource\Pages;

use App\Filament\Admin\Clusters\Projects\Resources\ProjectBudgetResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditProjectBudget extends EditRecord
{
    protected static string $resource = ProjectBudgetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete budget line')
                ->modalDescription('This will soft-delete the budget entry.')
                ->color('danger'),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
