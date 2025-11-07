<?php

namespace App\Filament\Admin\Clusters\Reports\Resources\ReportTemplateResource\Pages;

use App\Filament\Admin\Clusters\Reports\Resources\ReportTemplateResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListReportTemplates extends ListRecords
{
    protected static string $resource = ReportTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
