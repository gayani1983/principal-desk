<?php

namespace App\Filament\Admin\Clusters\StudentWelfare\Resources\StudentMedicalProfileResource\Pages;

use App\Filament\Admin\Clusters\StudentWelfare\Resources\StudentMedicalProfileResource;
use Filament\Resources\Pages\ListRecords;

class ListStudentMedicalProfiles extends ListRecords
{
    protected static string $resource = StudentMedicalProfileResource::class;
}
