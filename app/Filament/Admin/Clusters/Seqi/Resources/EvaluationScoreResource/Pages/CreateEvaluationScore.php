<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources\EvaluationScoreResource\Pages;

use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationScoreResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateEvaluationScore extends CreateRecord
{
    protected static string $resource = EvaluationScoreResource::class;

    protected ?string $heading = 'Create Evaluation Score';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
