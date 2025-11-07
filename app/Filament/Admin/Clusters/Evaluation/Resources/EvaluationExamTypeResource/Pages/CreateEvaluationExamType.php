<?php

namespace App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationExamTypeResource\Pages;

use App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationExamTypeResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateEvaluationExamType extends CreateRecord
{
    protected static string $resource = EvaluationExamTypeResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
