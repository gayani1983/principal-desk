<?php

namespace App\Filament\Admin\Clusters\StudentWelfare\Resources\StudentVaccinationResource\Pages;

use App\Filament\Admin\Clusters\StudentWelfare\Resources\StudentVaccinationResource;
use Filament\Resources\Pages\ListRecords;

class ListStudentVaccinations extends ListRecords
{
    protected static string $resource = StudentVaccinationResource::class;
}
