<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources\EvaluationRequirementResource\Pages;

use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationRequirementResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateEvaluationRequirement extends CreateRecord
{
    protected static string $resource = EvaluationRequirementResource::class;

    protected ?string $heading = 'Create Evaluation Requirement';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
