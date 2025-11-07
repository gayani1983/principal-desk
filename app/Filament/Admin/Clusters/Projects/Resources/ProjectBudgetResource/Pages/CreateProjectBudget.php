<?php

namespace App\Filament\Admin\Clusters\Projects\Resources\ProjectBudgetResource\Pages;

use App\Filament\Admin\Clusters\Projects\Resources\ProjectBudgetResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateProjectBudget extends CreateRecord
{
    protected static string $resource = ProjectBudgetResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
