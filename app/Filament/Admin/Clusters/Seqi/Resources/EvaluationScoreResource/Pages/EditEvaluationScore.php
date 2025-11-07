<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources\EvaluationScoreResource\Pages;

use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationScoreResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditEvaluationScore extends EditRecord
{
    protected static string $resource = EvaluationScoreResource::class;

    protected ?string $heading = 'Edit Evaluation Score';

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
