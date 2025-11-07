<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminSchoolVisionResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminSchoolVisionResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateAdminSchoolVision extends CreateRecord
{
    protected static string $resource = AdminSchoolVisionResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
