<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources\EvaluationQualitativeFeedbackResource\Pages;

use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationQualitativeFeedbackResource;
use Filament\Resources\Pages\ListRecords;

class ListEvaluationQualitativeFeedback extends ListRecords
{
    protected static string $resource = EvaluationQualitativeFeedbackResource::class;

    protected ?string $heading = 'Evaluation Qualitative Feedback';

    protected function getDefaultTableSortColumn(): ?string
    {
        return 'school_evaluation_id';
    }
}
