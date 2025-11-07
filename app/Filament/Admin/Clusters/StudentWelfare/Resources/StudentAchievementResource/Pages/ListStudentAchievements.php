<?php

namespace App\Filament\Admin\Clusters\StudentWelfare\Resources\StudentAchievementResource\Pages;

use App\Filament\Admin\Clusters\StudentWelfare\Resources\StudentAchievementResource;
use Filament\Resources\Pages\ListRecords;

class ListStudentAchievements extends ListRecords
{
    protected static string $resource = StudentAchievementResource::class;

    protected ?string $heading = 'Student Achievements';
}
