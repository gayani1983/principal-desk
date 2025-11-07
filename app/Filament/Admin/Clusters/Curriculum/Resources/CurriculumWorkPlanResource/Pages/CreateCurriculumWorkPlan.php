<?php

namespace App\Filament\Admin\Clusters\Curriculum\Resources\CurriculumWorkPlanResource\Pages;

use App\Filament\Admin\Clusters\Curriculum\Resources\CurriculumWorkPlanResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateCurriculumWorkPlan extends CreateRecord
{
    protected static string $resource = CurriculumWorkPlanResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
