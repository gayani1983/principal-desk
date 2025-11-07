<?php

namespace App\Filament\Admin\Clusters\Reports\Resources\ReportGenerationJobResource\Pages;

use App\Filament\Admin\Clusters\Reports\Resources\ReportGenerationJobResource;
use Filament\Resources\Pages\ListRecords;

class ListReportGenerationJobs extends ListRecords
{
    protected static string $resource = ReportGenerationJobResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
