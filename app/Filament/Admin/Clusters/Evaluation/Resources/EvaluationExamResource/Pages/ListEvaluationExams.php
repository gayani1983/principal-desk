<?php

namespace App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationExamResource\Pages;

use App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationExamResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListEvaluationExams extends ListRecords
{
    protected static string $resource = EvaluationExamResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
