<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources\EvaluationRequirementResource\Pages;

use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationRequirementResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditEvaluationRequirement extends EditRecord
{
    protected static string $resource = EvaluationRequirementResource::class;

    protected ?string $heading = 'Edit Evaluation Requirement';

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
