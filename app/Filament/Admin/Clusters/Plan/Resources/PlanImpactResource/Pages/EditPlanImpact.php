<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanImpactResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanImpactResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditPlanImpact extends EditRecord
{
    protected static string $resource = PlanImpactResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete impact')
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
