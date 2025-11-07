<?php

namespace App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationSbaAssignmentResource\Pages;

use App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationSbaAssignmentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListEvaluationSbaAssignments extends ListRecords
{
    protected static string $resource = EvaluationSbaAssignmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
