<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanActivityResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanActivityResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditPlanActivity extends EditRecord
{
    protected static string $resource = PlanActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete activity')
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
