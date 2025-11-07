<?php

namespace App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationExamTypeResource\Pages;

use App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationExamTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditEvaluationExamType extends EditRecord
{
    protected static string $resource = EvaluationExamTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
