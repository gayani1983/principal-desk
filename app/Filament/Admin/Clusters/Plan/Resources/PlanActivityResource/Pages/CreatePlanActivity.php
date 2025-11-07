<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanActivityResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanActivityResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreatePlanActivity extends CreateRecord
{
    protected static string $resource = PlanActivityResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
