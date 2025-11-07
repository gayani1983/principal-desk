<?php

namespace App\Filament\Admin\Clusters\StudentWelfare\Resources\StudentMedicalProfileResource\Pages;

use App\Filament\Admin\Clusters\StudentWelfare\Resources\StudentMedicalProfileResource;
use Filament\Resources\Pages\CreateRecord;

class CreateStudentMedicalProfile extends CreateRecord
{
    protected static string $resource = StudentMedicalProfileResource::class;
}
