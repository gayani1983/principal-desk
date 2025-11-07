<?php

namespace App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationSbaAssignmentResource\Pages;

use App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationSbaAssignmentResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditEvaluationSbaAssignment extends EditRecord
{
    protected static string $resource = EvaluationSbaAssignmentResource::class;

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
