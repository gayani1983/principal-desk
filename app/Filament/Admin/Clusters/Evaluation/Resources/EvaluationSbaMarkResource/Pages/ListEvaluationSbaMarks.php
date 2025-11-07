<?php

namespace App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationSbaMarkResource\Pages;

use App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationSbaMarkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListEvaluationSbaMarks extends ListRecords
{
    protected static string $resource = EvaluationSbaMarkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
