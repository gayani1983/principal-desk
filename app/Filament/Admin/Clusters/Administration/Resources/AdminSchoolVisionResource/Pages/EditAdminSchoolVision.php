<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminSchoolVisionResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminSchoolVisionResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditAdminSchoolVision extends EditRecord
{
    protected static string $resource = AdminSchoolVisionResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
