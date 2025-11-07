<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources\EvaluationCriterionResource\Pages;

use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationCriterionResource;
use Filament\Resources\Pages\ListRecords;

class ListEvaluationCriteria extends ListRecords
{
    protected static string $resource = EvaluationCriterionResource::class;

    protected ?string $heading = 'Evaluation Criteria';

    protected function getDefaultTableSortColumn(): ?string
    {
        return 'criterion_code';
    }
}
