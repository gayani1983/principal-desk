<?php

namespace App\Filament\Admin\Clusters\Curriculum\Resources\CurriculumExerciseBookResource\Pages;

use App\Filament\Admin\Clusters\Curriculum\Resources\CurriculumExerciseBookResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateCurriculumExerciseBook extends CreateRecord
{
    protected static string $resource = CurriculumExerciseBookResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
