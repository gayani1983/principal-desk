<?php

namespace App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationExamResource\Pages;

use App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationExamResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateEvaluationExam extends CreateRecord
{
    protected static string $resource = EvaluationExamResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
