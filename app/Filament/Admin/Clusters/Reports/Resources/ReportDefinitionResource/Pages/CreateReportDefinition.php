<?php

namespace App\Filament\Admin\Clusters\Reports\Resources\ReportDefinitionResource\Pages;

use App\Filament\Admin\Clusters\Reports\Resources\ReportDefinitionResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateReportDefinition extends CreateRecord
{
    protected static string $resource = ReportDefinitionResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
