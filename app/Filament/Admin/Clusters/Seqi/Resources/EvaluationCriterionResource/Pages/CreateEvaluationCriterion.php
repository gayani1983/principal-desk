<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources\EvaluationCriterionResource\Pages;

use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationCriterionResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateEvaluationCriterion extends CreateRecord
{
    protected static string $resource = EvaluationCriterionResource::class;

    protected ?string $heading = 'Create Evaluation Criterion';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
