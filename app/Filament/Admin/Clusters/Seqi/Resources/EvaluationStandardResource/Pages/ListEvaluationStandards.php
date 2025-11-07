<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources\EvaluationStandardResource\Pages;

use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationStandardResource;
use Filament\Resources\Pages\ListRecords;

class ListEvaluationStandards extends ListRecords
{
    protected static string $resource = EvaluationStandardResource::class;

    protected ?string $heading = 'Evaluation Standards';

    protected function getDefaultTableSortColumn(): ?string
    {
        return 'evaluation_field_id';
    }
}
