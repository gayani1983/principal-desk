<?php

namespace App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationSbaMarkResource\Pages;

use App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationSbaMarkResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateEvaluationSbaMark extends CreateRecord
{
    protected static string $resource = EvaluationSbaMarkResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
