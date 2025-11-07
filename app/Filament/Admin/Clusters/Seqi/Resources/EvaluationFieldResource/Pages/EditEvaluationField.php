<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources\EvaluationFieldResource\Pages;

use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationFieldResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditEvaluationField extends EditRecord
{
    protected static string $resource = EvaluationFieldResource::class;

    protected ?string $heading = 'Edit Evaluation Field';

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
