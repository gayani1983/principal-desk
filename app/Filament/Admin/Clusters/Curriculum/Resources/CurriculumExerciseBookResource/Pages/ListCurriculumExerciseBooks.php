<?php

namespace App\Filament\Admin\Clusters\Curriculum\Resources\CurriculumExerciseBookResource\Pages;

use App\Filament\Admin\Clusters\Curriculum\Resources\CurriculumExerciseBookResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCurriculumExerciseBooks extends ListRecords
{
    protected static string $resource = CurriculumExerciseBookResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
