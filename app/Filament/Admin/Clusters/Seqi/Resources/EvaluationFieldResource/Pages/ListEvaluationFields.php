<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources\EvaluationFieldResource\Pages;

use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationFieldResource;
use Filament\Resources\Pages\ListRecords;

class ListEvaluationFields extends ListRecords
{
    protected static string $resource = EvaluationFieldResource::class;

    protected ?string $heading = 'Evaluation Fields';

    protected function getDefaultTableSortColumn(): ?string
    {
        return 'field_number';
    }
}
