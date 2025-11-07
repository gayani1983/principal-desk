<?php

namespace App\Filament\Admin\Clusters\StudentWelfare\Resources\StudentMedicalProfileResource\Pages;

use App\Filament\Admin\Clusters\StudentWelfare\Resources\StudentMedicalProfileResource;
use Filament\Resources\Pages\EditRecord;

class EditStudentMedicalProfile extends EditRecord
{
    protected static string $resource = StudentMedicalProfileResource::class;
}
