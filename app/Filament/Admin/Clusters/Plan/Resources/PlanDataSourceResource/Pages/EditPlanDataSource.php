<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanDataSourceResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanDataSourceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditPlanDataSource extends EditRecord
{
    protected static string $resource = PlanDataSourceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete data source')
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
