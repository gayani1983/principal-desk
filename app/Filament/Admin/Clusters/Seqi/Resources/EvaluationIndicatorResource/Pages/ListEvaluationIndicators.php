<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources\EvaluationIndicatorResource\Pages;

use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationIndicatorResource;
use Filament\Resources\Pages\ListRecords;

class ListEvaluationIndicators extends ListRecords
{
    protected static string $resource = EvaluationIndicatorResource::class;

    protected ?string $heading = 'Evaluation Indicators';

    protected function getDefaultTableSortColumn(): ?string
    {
        return 'indicator_code';
    }
}
