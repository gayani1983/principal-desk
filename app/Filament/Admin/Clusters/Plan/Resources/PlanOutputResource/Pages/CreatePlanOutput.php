<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanOutputResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanOutputResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreatePlanOutput extends CreateRecord
{
    protected static string $resource = PlanOutputResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
