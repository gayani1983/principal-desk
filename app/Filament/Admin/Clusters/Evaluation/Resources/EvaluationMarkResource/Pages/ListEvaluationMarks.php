<?php

namespace App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationMarkResource\Pages;

use App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationMarkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListEvaluationMarks extends ListRecords
{
    protected static string $resource = EvaluationMarkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
