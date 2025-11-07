<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources\EvaluationScoreResource\Pages;

use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationScoreResource;
use Filament\Resources\Pages\ListRecords;

class ListEvaluationScores extends ListRecords
{
    protected static string $resource = EvaluationScoreResource::class;

    protected ?string $heading = 'Evaluation Scores';

    protected function getDefaultTableSortColumn(): ?string
    {
        return 'school_evaluation_id';
    }
}
