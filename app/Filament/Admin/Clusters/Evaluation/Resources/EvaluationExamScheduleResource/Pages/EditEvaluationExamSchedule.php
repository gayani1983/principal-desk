<?php

namespace App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationExamScheduleResource\Pages;

use App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationExamScheduleResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditEvaluationExamSchedule extends EditRecord
{
    protected static string $resource = EvaluationExamScheduleResource::class;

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
