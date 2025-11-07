<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanOutcomeResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanOutcomeResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreatePlanOutcome extends CreateRecord
{
    protected static string $resource = PlanOutcomeResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
