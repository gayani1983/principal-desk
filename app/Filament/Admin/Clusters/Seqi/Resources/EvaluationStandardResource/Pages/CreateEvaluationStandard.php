<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources\EvaluationStandardResource\Pages;

use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationStandardResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateEvaluationStandard extends CreateRecord
{
    protected static string $resource = EvaluationStandardResource::class;

    protected ?string $heading = 'Create Evaluation Standard';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
