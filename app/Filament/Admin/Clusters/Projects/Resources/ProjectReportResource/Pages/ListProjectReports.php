<?php

namespace App\Filament\Admin\Clusters\Projects\Resources\ProjectReportResource\Pages;

use App\Filament\Admin\Clusters\Projects\Resources\ProjectReportResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListProjectReports extends ListRecords
{
    protected static string $resource = ProjectReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
