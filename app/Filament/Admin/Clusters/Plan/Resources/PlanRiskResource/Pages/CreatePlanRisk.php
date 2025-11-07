<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanRiskResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanRiskResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreatePlanRisk extends CreateRecord
{
    protected static string $resource = PlanRiskResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
