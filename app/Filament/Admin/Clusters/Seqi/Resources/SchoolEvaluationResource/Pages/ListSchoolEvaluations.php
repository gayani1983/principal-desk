<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources\SchoolEvaluationResource\Pages;

use App\Filament\Admin\Clusters\Seqi\Resources\SchoolEvaluationResource;
use Filament\Resources\Pages\ListRecords;

class ListSchoolEvaluations extends ListRecords
{
    protected static string $resource = SchoolEvaluationResource::class;

    protected ?string $heading = 'School Evaluations';

    protected function getDefaultTableSortColumn(): ?string
    {
        return 'year';
    }

    protected function getDefaultTableSortDirection(): ?string
    {
        return 'desc';
    }
}
