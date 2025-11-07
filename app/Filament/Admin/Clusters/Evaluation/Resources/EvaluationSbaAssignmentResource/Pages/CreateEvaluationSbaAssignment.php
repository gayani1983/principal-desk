<?php

namespace App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationSbaAssignmentResource\Pages;

use App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationSbaAssignmentResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateEvaluationSbaAssignment extends CreateRecord
{
    protected static string $resource = EvaluationSbaAssignmentResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
