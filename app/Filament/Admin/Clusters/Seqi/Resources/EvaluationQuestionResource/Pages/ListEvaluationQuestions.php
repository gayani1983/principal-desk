<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources\EvaluationQuestionResource\Pages;

use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationQuestionResource;
use Filament\Resources\Pages\ListRecords;

class ListEvaluationQuestions extends ListRecords
{
    protected static string $resource = EvaluationQuestionResource::class;

    protected ?string $heading = 'Evaluation Questions';

    protected function getDefaultTableSortColumn(): ?string
    {
        return 'question_code';
    }
}
