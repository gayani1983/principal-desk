<?php

namespace App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationExamScheduleResource\Pages;

use App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationExamScheduleResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListEvaluationExamSchedules extends ListRecords
{
    protected static string $resource = EvaluationExamScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
