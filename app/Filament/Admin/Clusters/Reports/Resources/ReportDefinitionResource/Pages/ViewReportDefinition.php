<?php

namespace App\Filament\Admin\Clusters\Reports\Resources\ReportDefinitionResource\Pages;

use App\Filament\Admin\Clusters\Reports\Resources\ReportDefinitionResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewReportDefinition extends ViewRecord
{
    protected static string $resource = ReportDefinitionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->color('danger'),
        ];
    }
}
