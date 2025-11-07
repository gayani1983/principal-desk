<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources\EvaluationIndicatorResource\Pages;

use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationIndicatorResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateEvaluationIndicator extends CreateRecord
{
    protected static string $resource = EvaluationIndicatorResource::class;

    protected ?string $heading = 'Create Evaluation Indicator';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
