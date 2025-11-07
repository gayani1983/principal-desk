<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources\EvaluationQualitativeFeedbackResource\Pages;

use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationQualitativeFeedbackResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditEvaluationQualitativeFeedback extends EditRecord
{
    protected static string $resource = EvaluationQualitativeFeedbackResource::class;

    protected ?string $heading = 'Edit Evaluation Qualitative Feedback';

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
