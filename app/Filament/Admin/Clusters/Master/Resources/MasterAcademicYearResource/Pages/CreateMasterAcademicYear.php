<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterAcademicYearResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterAcademicYearResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateMasterAcademicYear extends CreateRecord
{
    protected static string $resource = MasterAcademicYearResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
