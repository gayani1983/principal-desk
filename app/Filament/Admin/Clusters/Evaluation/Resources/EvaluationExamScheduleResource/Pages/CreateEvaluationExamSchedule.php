<?php

namespace App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationExamScheduleResource\Pages;

use App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationExamScheduleResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateEvaluationExamSchedule extends CreateRecord
{
    protected static string $resource = EvaluationExamScheduleResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
