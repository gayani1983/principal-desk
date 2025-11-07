<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources\EvaluationCriterionResource\Pages;

use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationCriterionResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditEvaluationCriterion extends EditRecord
{
    protected static string $resource = EvaluationCriterionResource::class;

    protected ?string $heading = 'Edit Evaluation Criterion';

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
