<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanDataSourceResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanDataSourceResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreatePlanDataSource extends CreateRecord
{
    protected static string $resource = PlanDataSourceResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
