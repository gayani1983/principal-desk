<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources\EvaluationQualitativeFeedbackResource\Pages;

use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationQualitativeFeedbackResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateEvaluationQualitativeFeedback extends CreateRecord
{
    protected static string $resource = EvaluationQualitativeFeedbackResource::class;

    protected ?string $heading = 'Create Evaluation Qualitative Feedback';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
