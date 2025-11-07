<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanComponentResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanComponentResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreatePlanComponent extends CreateRecord
{
    protected static string $resource = PlanComponentResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
