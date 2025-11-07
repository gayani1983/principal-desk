<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanExpenseSourceResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanExpenseSourceResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreatePlanExpenseSource extends CreateRecord
{
    protected static string $resource = PlanExpenseSourceResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
