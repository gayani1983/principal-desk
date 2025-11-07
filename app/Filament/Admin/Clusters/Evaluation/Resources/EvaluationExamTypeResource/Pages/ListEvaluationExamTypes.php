<?php

namespace App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationExamTypeResource\Pages;

use App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationExamTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListEvaluationExamTypes extends ListRecords
{
    protected static string $resource = EvaluationExamTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
