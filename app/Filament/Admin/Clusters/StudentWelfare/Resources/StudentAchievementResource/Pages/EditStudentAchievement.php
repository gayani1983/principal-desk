<?php

namespace App\Filament\Admin\Clusters\StudentWelfare\Resources\StudentAchievementResource\Pages;

use App\Filament\Admin\Clusters\StudentWelfare\Resources\StudentAchievementResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditStudentAchievement extends EditRecord
{
    protected static string $resource = StudentAchievementResource::class;

    protected ?string $heading = 'Edit Student Achievement';

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
