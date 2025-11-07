<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanKpiResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanKpiResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreatePlanKpi extends CreateRecord
{
    protected static string $resource = PlanKpiResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
