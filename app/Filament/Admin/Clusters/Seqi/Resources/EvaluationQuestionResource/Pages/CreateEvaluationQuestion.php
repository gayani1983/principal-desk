<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources\EvaluationQuestionResource\Pages;

use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationQuestionResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateEvaluationQuestion extends CreateRecord
{
    protected static string $resource = EvaluationQuestionResource::class;

    protected ?string $heading = 'Create Evaluation Question';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
