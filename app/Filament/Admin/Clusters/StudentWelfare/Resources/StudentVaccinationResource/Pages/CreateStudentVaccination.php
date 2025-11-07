<?php

namespace App\Filament\Admin\Clusters\StudentWelfare\Resources\StudentVaccinationResource\Pages;

use App\Filament\Admin\Clusters\StudentWelfare\Resources\StudentVaccinationResource;
use Filament\Resources\Pages\CreateRecord;

class CreateStudentVaccination extends CreateRecord
{
    protected static string $resource = StudentVaccinationResource::class;
}
