<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources\EvaluationFieldResource\Pages;

use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationFieldResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateEvaluationField extends CreateRecord
{
    protected static string $resource = EvaluationFieldResource::class;

    protected ?string $heading = 'Create Evaluation Field';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
