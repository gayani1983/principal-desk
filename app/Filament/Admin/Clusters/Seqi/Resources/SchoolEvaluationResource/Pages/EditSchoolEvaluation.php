<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources\SchoolEvaluationResource\Pages;

use App\Filament\Admin\Clusters\Seqi\Resources\SchoolEvaluationResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditSchoolEvaluation extends EditRecord
{
    protected static string $resource = SchoolEvaluationResource::class;

    protected ?string $heading = 'Edit School Evaluation';

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
