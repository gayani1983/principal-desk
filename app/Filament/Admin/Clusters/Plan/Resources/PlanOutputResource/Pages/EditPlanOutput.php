<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanOutputResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanOutputResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditPlanOutput extends EditRecord
{
    protected static string $resource = PlanOutputResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete output')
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
