<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources\EvaluationIndicatorResource\Pages;

use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationIndicatorResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditEvaluationIndicator extends EditRecord
{
    protected static string $resource = EvaluationIndicatorResource::class;

    protected ?string $heading = 'Edit Evaluation Indicator';

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
