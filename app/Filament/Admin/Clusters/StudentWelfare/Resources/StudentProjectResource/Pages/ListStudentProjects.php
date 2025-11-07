<?php

namespace App\Filament\Admin\Clusters\StudentWelfare\Resources\StudentProjectResource\Pages;

use App\Filament\Admin\Clusters\StudentWelfare\Resources\StudentProjectResource;
use Filament\Resources\Pages\ListRecords;

class ListStudentProjects extends ListRecords
{
    protected static string $resource = StudentProjectResource::class;

    protected ?string $heading = 'Student Projects';
}
