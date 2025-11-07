<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources\EvaluationStandardResource\Pages;

use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationStandardResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditEvaluationStandard extends EditRecord
{
    protected static string $resource = EvaluationStandardResource::class;

    protected ?string $heading = 'Edit Evaluation Standard';

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
