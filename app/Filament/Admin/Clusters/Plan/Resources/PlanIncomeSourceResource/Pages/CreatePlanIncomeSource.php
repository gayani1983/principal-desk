<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanIncomeSourceResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanIncomeSourceResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreatePlanIncomeSource extends CreateRecord
{
    protected static string $resource = PlanIncomeSourceResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
