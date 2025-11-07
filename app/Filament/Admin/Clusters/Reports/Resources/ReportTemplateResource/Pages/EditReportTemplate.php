<?php

namespace App\Filament\Admin\Clusters\Reports\Resources\ReportTemplateResource\Pages;

use App\Filament\Admin\Clusters\Reports\Resources\ReportTemplateResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditReportTemplate extends EditRecord
{
    protected static string $resource = ReportTemplateResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
