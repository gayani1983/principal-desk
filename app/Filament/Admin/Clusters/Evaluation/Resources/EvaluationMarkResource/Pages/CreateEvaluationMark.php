<?php

namespace App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationMarkResource\Pages;

use App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationMarkResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateEvaluationMark extends CreateRecord
{
    protected static string $resource = EvaluationMarkResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
