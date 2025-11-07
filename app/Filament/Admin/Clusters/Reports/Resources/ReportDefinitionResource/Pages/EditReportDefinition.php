<?php

namespace App\Filament\Admin\Clusters\Reports\Resources\ReportDefinitionResource\Pages;

use App\Filament\Admin\Clusters\Reports\Resources\ReportDefinitionResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditReportDefinition extends EditRecord
{
    protected static string $resource = ReportDefinitionResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
