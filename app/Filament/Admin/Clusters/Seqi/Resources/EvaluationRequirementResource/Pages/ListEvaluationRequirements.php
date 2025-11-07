<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources\EvaluationRequirementResource\Pages;

use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationRequirementResource;
use Filament\Resources\Pages\ListRecords;

class ListEvaluationRequirements extends ListRecords
{
    protected static string $resource = EvaluationRequirementResource::class;

    protected ?string $heading = 'Evaluation Requirements';

    protected function getDefaultTableSortColumn(): ?string
    {
        return 'evaluation_standard_id';
    }
}
