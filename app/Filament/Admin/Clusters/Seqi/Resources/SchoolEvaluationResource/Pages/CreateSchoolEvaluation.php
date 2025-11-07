<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources\SchoolEvaluationResource\Pages;

use App\Filament\Admin\Clusters\Seqi\Resources\SchoolEvaluationResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateSchoolEvaluation extends CreateRecord
{
    protected static string $resource = SchoolEvaluationResource::class;

    protected ?string $heading = 'Create School Evaluation';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
