<?php

namespace App\Filament\Admin\Clusters\Curriculum\Resources\CurriculumClassRecordResource\Pages;

use App\Filament\Admin\Clusters\Curriculum\Resources\CurriculumClassRecordResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateCurriculumClassRecord extends CreateRecord
{
    protected static string $resource = CurriculumClassRecordResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
