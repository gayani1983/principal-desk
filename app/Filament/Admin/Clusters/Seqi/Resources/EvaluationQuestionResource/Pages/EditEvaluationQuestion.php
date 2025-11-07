<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources\EvaluationQuestionResource\Pages;

use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationQuestionResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditEvaluationQuestion extends EditRecord
{
    protected static string $resource = EvaluationQuestionResource::class;

    protected ?string $heading = 'Edit Evaluation Question';

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
