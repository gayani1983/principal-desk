<?php

namespace App\Filament\Admin\Clusters\Projects\Resources\ProjectReportResource\Pages;

use App\Filament\Admin\Clusters\Projects\Resources\ProjectReportResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateProjectReport extends CreateRecord
{
    protected static string $resource = ProjectReportResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
