<?php

namespace App\Filament\Admin\Clusters\StudentWelfare\Resources\StudentAchievementResource\Pages;

use App\Filament\Admin\Clusters\StudentWelfare\Resources\StudentAchievementResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateStudentAchievement extends CreateRecord
{
    protected static string $resource = StudentAchievementResource::class;

    protected ?string $heading = 'Add Student Achievement';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
