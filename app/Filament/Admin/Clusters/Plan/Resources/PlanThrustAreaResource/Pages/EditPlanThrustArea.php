<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanThrustAreaResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanThrustAreaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditPlanThrustArea extends EditRecord
{
    protected static string $resource = PlanThrustAreaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete thrust area')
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
